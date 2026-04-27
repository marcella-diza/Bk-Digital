<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $emailTarget;

    public function __construct(string $otp, string $emailTarget)
    {
        $this->otp         = $otp;
        $this->emailTarget = $emailTarget;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[BK Digital] Kode OTP Reset Kata Sandi',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
        );
    }
}