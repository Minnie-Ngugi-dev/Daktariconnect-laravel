<?php

namespace App\Mail;

use App\Models\Claim;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ClaimStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Claim $claim, public string $statusLabel) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "SHA Claim {$this->claim->claim_ref} — ".ucfirst($this->statusLabel));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.claim-status');
    }
}