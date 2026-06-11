<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupportRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    public $payload;

    /**
     * Create a new message instance.
     */
    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('New Support Request from ' . ($this->payload['name'] ?? 'Website'))
                    ->markdown('emails.support_request')
                    ->with(['payload' => $this->payload]);
    }
}
