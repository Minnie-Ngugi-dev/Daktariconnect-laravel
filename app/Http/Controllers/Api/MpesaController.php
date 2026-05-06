<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\PaymentConfirmedMail;
use App\Models\Appointment;
use App\Models\Notification;
use App\Models\Payment;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MpesaController extends Controller
{
    private function baseUrl(): string
    {
        return config('mpesa.env') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    private function getAccessToken(): string
    {
        $key    = config('mpesa.consumer_key');
        $secret = config('mpesa.consumer_secret');

        if (empty($key) || empty($secret)) {
            throw new \Exception('M-Pesa credentials not set in .env (MPESA_CONSUMER_KEY / MPESA_CONSUMER_SECRET)');
        }

        $response = Http::withBasicAuth($key, $secret)
            ->timeout(30)
            ->retry(2, 500)
            ->get($this->baseUrl() . '/oauth/v1/generate?grant_type=client_credentials');

        if (!$response->successful()) {
            throw new \Exception('M-Pesa token failed (' . $response->status() . '): ' . $response->body());
        }

        $token = $response->json('access_token');
        if (!$token) {
            throw new \Exception('Empty access_token from M-Pesa: ' . $response->body());
        }

        return $token;
    }

    private function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[\s\-\(\)]+/', '', $phone);
        $phone = ltrim($phone, '+');

        if (str_starts_with($phone, '254')) return $phone;
        if (str_starts_with($phone, '0'))   return '254' . substr($phone, 1);
        if (preg_match('/^[71]/', $phone))   return '254' . $phone;

        return $phone;
    }

    public function stkPush(Request $request)
    {
        $request->validate([
            'appointment_id' => ['required', 'exists:appointments,id'],
            'phone'          => ['required', 'string', 'min:9', 'max:15'],
            'amount'         => ['required', 'numeric', 'min:1', 'max:150000'],
        ]);

        $appointment = Appointment::with(['user', 'hospital'])->findOrFail($request->appointment_id);

        if ($appointment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $existingPaid = Payment::where('appointment_id', $appointment->id)
            ->where('status', 'completed')->first();
        if ($existingPaid) {
            return response()->json([
                'message' => 'This appointment has already been paid.',
                'receipt' => $existingPaid->mpesa_receipt_number,
                'already_paid' => true,
            ], 422);
        }

        Payment::where('appointment_id', $appointment->id)
            ->where('status', 'pending')
            ->where('created_at', '<', now()->subMinutes(10))
            ->update(['status' => 'failed']);

        $phone     = $this->normalizePhone($request->phone);
        $amount    = (int) ceil($request->amount);
        
        if ($amount < 1) {
            return response()->json([
                'message' => 'Payment amount must be at least 1 KES.',
                'minimum_amount' => 1
            ], 422);
        }
        
        $timestamp = now()->format('YmdHis');
        $password  = base64_encode(
            config('mpesa.shortcode') . config('mpesa.passkey') . $timestamp
        );

        Log::info('MPesa STK Push attempt', [
            'appointment_id' => $appointment->id,
            'phone_raw'      => $request->phone,
            'phone_norm'     => $phone,
            'amount'         => $amount,
        ]);

        try {
            $token = $this->getAccessToken();

            $response = Http::withToken($token)
                ->timeout(30)
                ->post($this->baseUrl() . '/mpesa/stkpush/v1/processrequest', [
                    'BusinessShortCode' => config('mpesa.shortcode'),
                    'Password'          => $password,
                    'Timestamp'         => $timestamp,
                    'TransactionType'   => 'CustomerPayBillOnline',
                    'Amount'            => $amount,
                    'PartyA'            => $phone,
                    'PartyB'            => config('mpesa.shortcode'),
                    'PhoneNumber'       => $phone,
                    'CallBackURL'       => config('mpesa.callback_url'),
                    'AccountReference'  => $appointment->appointment_ref,
                    'TransactionDesc'   => 'DaktariConnect Appointment',
                ]);

            $data = $response->json();

            Log::info('MPesa STK Response', [
                'http_status' => $response->status(),
                'body'        => $data,
            ]);

            if ($response->successful() && isset($data['CheckoutRequestID'])) {
                Payment::updateOrCreate(
                    ['appointment_id' => $appointment->id, 'status' => 'pending'],
                    [
                        'user_id'                   => $request->user()->id,
                        'mpesa_checkout_request_id' => $data['CheckoutRequestID'],
                        'mpesa_merchant_request_id' => $data['MerchantRequestID'] ?? null,
                        'phone'                     => $phone,
                        'amount'                    => $amount,
                        'status'                    => 'pending',
                    ]
                );

                $appointment->update(['payment_status' => 'pending']);

                return response()->json([
                    'message'             => "STK Push sent! Please enter your M-Pesa PIN to pay KES {$amount}.",
                    'checkout_request_id' => $data['CheckoutRequestID'],
                    'amount'              => $amount,
                    'phone'               => $request->phone,
                ]);
            }

            $errMsg = $data['errorMessage'] ?? $data['ResultDesc'] ?? $data['CustomerMessage'] ?? 'M-Pesa STK Push failed.';
            Log::error('MPesa STK failed', ['data' => $data]);

            return response()->json(['message' => $errMsg, 'debug' => $data], 500);

        } catch (\Exception $e) {
            Log::error('MPesa STK Exception', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);
            return response()->json([
                'message' => 'Payment service error: ' . $e->getMessage()
            ], 503);
        }
    }

    // WORKING CALLBACK - FIXED VERSION
    public function callback(Request $request)
    {
        // Log everything for debugging
        Log::info('========== MPESA CALLBACK RECEIVED ==========');
        Log::info('Request Method: ' . $request->method());
        Log::info('Request Headers: ' . json_encode($request->headers->all()));
        Log::info('Request Content: ' . $request->getContent());
        Log::info('Request All: ' . json_encode($request->all()));
        Log::info('==========================================');
        
        try {
            // Get the raw content
            $rawContent = $request->getContent();
            $payload = json_decode($rawContent, true);
            
            // If JSON decode fails, try to get from request all
            if (!$payload) {
                $payload = $request->all();
            }
            
            Log::info('Decoded Payload: ' . json_encode($payload));
            
            // Extract the STK callback data (handle different formats)
            $stkCallback = null;
            
            if (isset($payload['Body']['stkCallback'])) {
                $stkCallback = $payload['Body']['stkCallback'];
            } elseif (isset($payload['stkCallback'])) {
                $stkCallback = $payload['stkCallback'];
            } elseif (isset($payload['ResultCode'])) {
                $stkCallback = $payload;
            }
            
            if (!$stkCallback) {
                Log::error('Invalid callback format - no stkCallback found');
                return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Invalid format']);
            }
            
            $checkoutRequestId = $stkCallback['CheckoutRequestID'] ?? null;
            $resultCode = (int) ($stkCallback['ResultCode'] ?? 1);
            $resultDesc = $stkCallback['ResultDesc'] ?? 'Unknown';
            
            Log::info('Processing callback', [
                'checkout_id' => $checkoutRequestId,
                'result_code' => $resultCode,
                'result_desc' => $resultDesc
            ]);
            
            if (!$checkoutRequestId) {
                Log::error('No CheckoutRequestID in callback');
                return response()->json(['ResultCode' => 1, 'ResultDesc' => 'No checkout ID']);
            }
            
            // Find the payment
            $payment = Payment::where('mpesa_checkout_request_id', $checkoutRequestId)->first();
            
            if (!$payment) {
                Log::warning('Payment not found for checkout_id: ' . $checkoutRequestId);
                // Still return success to M-Pesa to avoid retries
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }
            
            Log::info('Found payment', ['payment_id' => $payment->id, 'current_status' => $payment->status]);
            
            if ($resultCode === 0) {
                // Payment successful
                $metadata = $stkCallback['CallbackMetadata']['Item'] ?? [];
                $receiptNumber = null;
                $paidAmount = null;
                $transactionDate = null;
                
                foreach ($metadata as $item) {
                    if ($item['Name'] === 'MpesaReceiptNumber') {
                        $receiptNumber = $item['Value'];
                    }
                    if ($item['Name'] === 'Amount') {
                        $paidAmount = $item['Value'];
                    }
                    if ($item['Name'] === 'TransactionDate') {
                        $transactionDate = $item['Value'];
                    }
                }
                
                Log::info('Payment successful', [
                    'receipt' => $receiptNumber,
                    'amount' => $paidAmount,
                    'transaction_date' => $transactionDate
                ]);
                
                $payment->update([
                    'status' => 'completed',
                    'mpesa_receipt_number' => $receiptNumber,
                    'result_code' => 0,
                    'result_description' => $resultDesc,
                    'paid_at' => now(),
                    'amount' => $paidAmount ?? $payment->amount,
                    'raw_callback' => $payload,
                ]);
                
                // Update appointment
                $appointment = Appointment::find($payment->appointment_id);
                if ($appointment) {
                    $appointment->update([
                        'payment_status' => 'paid',
                        'status' => 'confirmed',
                        'confirmed_at' => now(),
                    ]);
                    
                    Log::info('Appointment updated', ['appointment_id' => $appointment->id]);
                    
                    // Create notification
                    Notification::create([
                        'user_id' => $appointment->user_id,
                        'title' => 'Payment Confirmed! 💰',
                        'message' => "Payment of KES {$paidAmount} confirmed. Receipt: {$receiptNumber}",
                        'type' => 'success',
                    ]);
                    
                    // Send email (optional, handle gracefully)
                    try {
                        if ($appointment->user && $appointment->user->email) {
                            Mail::to($appointment->user->email)->send(new PaymentConfirmedMail($appointment, $payment));
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to send payment email: ' . $e->getMessage());
                    }
                    
                    // Send SMS (optional, handle gracefully)
                    try {
                        $smsService = new SmsService();
                        if (method_exists($smsService, 'sendPaymentConfirmation')) {
                            $smsService->sendPaymentConfirmation($appointment, $payment);
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to send payment SMS: ' . $e->getMessage());
                    }
                }
                
            } else {
                // Payment failed
                $errorMessages = [
                    1 => 'Insufficient funds',
                    17 => 'Transaction limit exceeded',
                    1032 => 'Transaction cancelled by user',
                    1037 => 'Transaction timeout',
                    2001 => 'Invalid amount',
                    2002 => 'Invalid phone number',
                ];
                
                $errorMessage = $errorMessages[$resultCode] ?? $resultDesc;
                
                Log::warning('Payment failed', [
                    'payment_id' => $payment->id,
                    'result_code' => $resultCode,
                    'error' => $errorMessage
                ]);
                
                $payment->update([
                    'status' => 'failed',
                    'result_code' => $resultCode,
                    'result_description' => $errorMessage,
                    'raw_callback' => $payload,
                ]);
                
                // Update appointment
                $appointment = Appointment::find($payment->appointment_id);
                if ($appointment) {
                    $appointment->update(['payment_status' => 'failed']);
                    
                    Notification::create([
                        'user_id' => $appointment->user_id,
                        'title' => 'Payment Failed ❌',
                        'message' => "Payment failed: {$errorMessage}. Please try again.",
                        'type' => 'error',
                    ]);
                }
            }
            
            // Always return success to M-Pesa
            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Success'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Callback processing error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Return success to M-Pesa even on error to prevent retries
            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Accepted'
            ]);
        }
    }

    public function checkStatus(Request $request, $appointmentId)
    {
        $payment = Payment::where('appointment_id', $appointmentId)
            ->where('user_id', $request->user()->id)
            ->latest()
            ->first();

        if (!$payment) {
            return response()->json(['status' => 'not_found']);
        }

        // If still pending after 20 seconds, query M-Pesa
        if ($payment->status === 'pending' && $payment->created_at->diffInSeconds(now()) > 20) {
            Log::info('Auto-querying M-Pesa for pending payment', ['payment_id' => $payment->id]);
            
            try {
                $timestamp = now()->format('YmdHis');
                $password = base64_encode(config('mpesa.shortcode') . config('mpesa.passkey') . $timestamp);
                $token = $this->getAccessToken();

                $response = Http::withToken($token)->timeout(30)
                    ->post($this->baseUrl() . '/mpesa/stkpushquery/v1/query', [
                        'BusinessShortCode' => config('mpesa.shortcode'),
                        'Password' => $password,
                        'Timestamp' => $timestamp,
                        'CheckoutRequestID' => $payment->mpesa_checkout_request_id,
                    ]);

                $result = $response->json();
                Log::info('Auto-query result', ['result' => $result]);
                
                if (isset($result['ResultCode'])) {
                    if ($result['ResultCode'] == 0) {
                        $payment->update([
                            'status' => 'completed',
                            'paid_at' => now(),
                        ]);
                        
                        $appointment = Appointment::find($payment->appointment_id);
                        if ($appointment) {
                            $appointment->update(['payment_status' => 'paid']);
                        }
                    } elseif ($result['ResultCode'] == 1032) {
                        $payment->update(['status' => 'failed']);
                    }
                }
            } catch (\Exception $e) {
                Log::error('Auto-query failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => $payment->status,
            'receipt' => $payment->mpesa_receipt_number,
            'amount' => $payment->amount,
            'paid_at' => $payment->paid_at,
            'phone' => $payment->phone,
        ]);
    }

    public function queryStatus(Request $request)
    {
        $request->validate(['checkout_request_id' => ['required', 'string']]);

        $payment = Payment::where('mpesa_checkout_request_id', $request->checkout_request_id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found.'], 404);
        }

        if (in_array($payment->status, ['completed', 'failed'])) {
            return response()->json([
                'status' => $payment->status,
                'receipt' => $payment->mpesa_receipt_number,
            ]);
        }

        try {
            $timestamp = now()->format('YmdHis');
            $password = base64_encode(config('mpesa.shortcode') . config('mpesa.passkey') . $timestamp);
            $token = $this->getAccessToken();

            $response = Http::withToken($token)->timeout(30)
                ->post($this->baseUrl() . '/mpesa/stkpushquery/v1/query', [
                    'BusinessShortCode' => config('mpesa.shortcode'),
                    'Password' => $password,
                    'Timestamp' => $timestamp,
                    'CheckoutRequestID' => $request->checkout_request_id,
                ]);

            $data = $response->json();
            $resultCode = (int) ($data['ResultCode'] ?? -1);

            if ($resultCode === 0) {
                $payment->update(['status' => 'completed', 'paid_at' => now()]);
                return response()->json(['status' => 'completed']);
            }
            if ($resultCode === 1032) {
                $payment->update(['status' => 'failed']);
                return response()->json(['status' => 'cancelled']);
            }

            return response()->json(['status' => 'pending', 'message' => $data['ResultDesc'] ?? 'Pending.']);

        } catch (\Exception $e) {
            Log::error('MPesa query error: ' . $e->getMessage());
            return response()->json(['status' => 'unknown'], 503);
        }
    }

    public function devComplete(Request $request)
    {
        if (config('app.env') === 'production') {
            return response()->json(['message' => 'Not available in production.'], 403);
        }

        $request->validate(['appointment_id' => ['required', 'exists:appointments,id']]);

        $payment = Payment::where('appointment_id', $request->appointment_id)->latest()->first();

        if (!$payment) {
            $appointment = Appointment::findOrFail($request->appointment_id);
            $payment = Payment::create([
                'appointment_id' => $appointment->id,
                'user_id' => $appointment->user_id,
                'mpesa_checkout_request_id' => 'DEV_' . \Illuminate\Support\Str::random(20),
                'phone' => '254712345678',
                'amount' => max(1, (int) $appointment->amount_due),
                'status' => 'pending',
            ]);
        }

        $receipt = 'SIM' . strtoupper(\Illuminate\Support\Str::random(7));
        $amount = (int) $payment->amount;

        $payment->update([
            'status' => 'completed',
            'mpesa_receipt_number' => $receipt,
            'result_code' => 0,
            'result_description' => 'Simulated payment',
            'paid_at' => now(),
            'amount' => $amount,
        ]);

        $appointment = Appointment::with(['user', 'hospital', 'doctor'])
            ->find($payment->appointment_id);

        if ($appointment) {
            $appointment->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            Notification::create([
                'user_id' => $appointment->user_id,
                'title' => '💰 Payment Confirmed! (Dev)',
                'message' => "Simulated payment of KES {$amount} confirmed. Receipt: {$receipt}.",
                'type' => 'success',
            ]);
        }

        return response()->json([
            'status' => 'completed',
            'receipt' => $receipt,
            'amount' => $amount,
            'appointment' => $appointment,
            'payment' => $payment,
        ]);
    }
}