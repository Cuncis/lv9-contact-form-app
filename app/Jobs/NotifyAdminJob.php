<?php

namespace App\Jobs;

use App\Mail\NewContactMessageMail;
use App\Models\ContactMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifyAdminJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // How many times to retry if it fails
    public int $tries = 3;

    // Delay between retries (in seconds)
    public int $backoff = 60;

    public function __construct(
        public readonly ContactMessage $message,
        public readonly string $adminEmail,
    ) {}

    public function handle(): void
    {
        Mail::to($this->adminEmail)->send(new NewContactMessageMail($this->message));
    }

    // What to do if job fails after all retries
    public function failed(\Throwable $exception): void
    {
        logger()->error('NotifyAdminJob failed', [
            'message_id' => $this->message->id,
            'error'      => $exception->getMessage(),
        ]);
    }
}
