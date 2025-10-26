<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SmtpMail extends Mailable
{

    public string $body;

    public function __construct(string $body)
    {
        $this->body = $body;
    }

    public function build()
    {
        return $this->subject('Test Email from Laravel blog project')
                    ->view('emails.test')
                    ->with(['body' => 'This is a test email from Blog project']);
    }
}
