<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ManagerOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $otp,
        public string $targetName,
        public string $targetEmail,
        public string $targetRole = 'manager'
    ) {
    }

    public function envelope(): Envelope
    {
        $roleLabel = $this->targetRole === 'admin' ? 'Admin' : 'Manager';

        return new Envelope(
            subject: 'OTP Verification for New ' . $roleLabel . ' Account',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.manager-otp',
        );
    }
}