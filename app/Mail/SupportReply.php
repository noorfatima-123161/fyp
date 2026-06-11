<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupportReply extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;
    public $response;

    public function __construct($ticket, $response)
    {
        $this->ticket = $ticket;
        $this->response = $response;
    }

    public function build()
    {
        return $this->subject('Response to your support request')
                    ->markdown('emails.support_reply')
                    ->with(['ticket' => $this->ticket, 'response' => $this->response]);
    }
}
