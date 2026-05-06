<?php

namespace App\Mail;

use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment, public Payment $payment) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Payment Confirmed — KES '.number_format($this->payment->amount,2));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment-confirmed');
    }
}