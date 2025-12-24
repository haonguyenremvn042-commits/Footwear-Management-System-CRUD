<?php

namespace App\Jobs;

use App\Mail\QueuedDemoMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendQueuedEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var string
     */
    public string $email;

    /**
     * @var string
     */
    public string $subjectLine;

    /**
     * @var string
     */
    public string $body;

    /**
     * Create a new job instance.
     */
    public function __construct(string $email, string $subjectLine, string $body)
    {
        $this->email = $email;
        $this->subjectLine = $subjectLine;
        $this->body = $body;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->email)->send(
            new QueuedDemoMail($this->subjectLine, $this->body)
        );
    }
}
