<?php

namespace App\Jobs;

use App\Mail\WelcomeEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(public array $data) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Simulate sending email
            Mail::to($this->data['email'])->send(new WelcomeEmail($this->data));
            Log::info("Email sent to: " . $this->data['email']);
        } catch (\Exception $e) {
            // Handle the exception (e.g., log it)
            Log::error('Failed to send email: ' . $e->getMessage());
        }
    }
}
