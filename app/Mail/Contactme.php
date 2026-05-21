<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class Contactme extends Mailable
{
    use Queueable, SerializesModels;
public $recievedata;
    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->recievedata=$data;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Contactme',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            /* The line `view: 'Front/recievemail/recieve',` in the `Contactme` class is specifying the
            view file that should be used for rendering the email content. In this case, it is
            indicating that the email content should be rendered using the view file located at
            'Front/recievemail/recieve'. This view file likely contains the HTML markup and any
            dynamic data that should be included in the email being sent. */
            view: 'Front.Pages.recievemail.recieve',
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
