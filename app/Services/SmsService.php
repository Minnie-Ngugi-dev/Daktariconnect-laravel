<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class SmsService
{
    private string $apiKey;
    private string $username;
    private string $senderId;

    public function __construct()
    {
        $this->apiKey   = config('services.africastalking.api_key', '');
        $this->username = config('services.africastalking.username', 'sandbox');
        $this->senderId = config('services.africastalking.sender_id', 'DaktariCo');
    }

    public function send(string $phone, string $message): bool
    {
        if (empty($this->apiKey) || $this->apiKey === 'your_africastalking_api_key') {
            // Log the SMS instead of sending (local dev)
            Log::info('SMS (not sent — no API key)', [
                'to'      => $phone,
                'message' => $message,
            ]);
            return true;
        }

        try {
            $response = Http::withHeaders([
                'apiKey'       => $this->apiKey,
                'Accept'       => 'application/json',
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])->asForm()->post('https://api.africastalking.com/version1/messaging', [
                'username' => $this->username,
                'to'       => $phone,
                'message'  => $message,
                'from'     => $this->senderId,
            ]);

            Log::info('SMS sent', ['phone' => $phone, 'response' => $response->json()]);
            return $response->successful();
        } catch (\Exception $e) {
            Log::error('SMS send error: ' . $e->getMessage());
            return false;
        }
    }

    public function sendPaymentConfirmation(Appointment $appointment, Payment $payment): bool
    {
        $phone = $appointment->user->phone ?? '';
        if (empty($phone)) return false;

        // Normalize: ensure it starts with + for international format
        if (!str_starts_with($phone, '+')) {
            $phone = '+' . ltrim($phone, '0');
            if (!str_starts_with($phone, '+254')) {
                $phone = '+254' . substr($phone, -9);
            }
        }

        $msg = "DaktariConnect: Payment confirmed!\n"
             . "Amount: KES " . number_format($payment->amount) . "\n"
             . "Receipt: {$payment->mpesa_receipt_number}\n"
             . "Appointment: {$appointment->appointment_ref}\n"
             . "Date: {$appointment->appointment_date} at {$appointment->appointment_time}\n"
             . "Dr. {$appointment->doctor->name} @ {$appointment->hospital->name}.\n"
             . "Thank you for using DaktariConnect!";

        return $this->send($phone, $msg);
    }

    public function sendAppointmentBooked(Appointment $appointment): bool
    {
        $phone = $appointment->user->phone ?? '';
        if (empty($phone)) return false;

        if (!str_starts_with($phone, '+')) {
            $phone = '+254' . substr(ltrim($phone, '+0'), -9);
        }

        $msg = "DaktariConnect: Appointment booked!\n"
             . "Ref: {$appointment->appointment_ref}\n"
             . "Dr. {$appointment->doctor->name}\n"
             . "Hospital: {$appointment->hospital->name}\n"
             . "Date: {$appointment->appointment_date} at {$appointment->appointment_time}\n"
             . "Arrive 15 mins early. Reply CANCEL to cancel.";

        return $this->send($phone, $msg);
    }
}