<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use App\Models\Grouppromotion;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GrouppromotionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $grouppromotion;

    /**
     * Create a new message instance.
     *
     * @param Grouppromotion $grouppromotion
     * @return void
     */
    public function __construct(Grouppromotion $grouppromotion)
    {
        $this->grouppromotion = $grouppromotion;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Grouppromotion Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.grouppromotion',
            with: [
                'name' => $this->grouppromotion->name,
                'description' => $this->grouppromotion->description,
                'image' => asset($this->grouppromotion->image),
                'duration' => $this->grouppromotion->duration,
                'link' => $this->grouppromotion->link,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromPath(public_path($this->grouppromotion->image))
        ];
    }
}
