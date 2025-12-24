<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QueuedDemoMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public string $subjectLine,
        public string $body
    ) {
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this
            ->subject($this->subjectLine)
            ->view('emails.queue-demo')
            ->with([
                'body' => $this->body,
            ]);
    }
}
