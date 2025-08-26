<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
class TaskDoneMail extends Mailable
{
    use Queueable, SerializesModels;

    public $fullName;

    /**
     * Create a new message instance.
     */
    public function __construct($fullName)
    {

        Log::info("bsfhdshfkj", [$fullName]);
        $this->fullName = $fullName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Task Done Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        Log::info("bsfhdshfkj111");
        return new Content(
            view: 'emails.task_done',
          
            with: [
                'fullName' => $this->fullName,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

