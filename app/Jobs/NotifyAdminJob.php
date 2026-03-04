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
        public readonly ContactMessage $message, // readonly = PHP 8.1+ promoted property
    ) {}

    public function handle(): void
    {
        // Get admin email from config — falls back to APP_URL domain
        $adminEmail = config('mail.admin_email', config('app.admin_email', 'admin@example.com'));

        Mail::to($adminEmail)->send(new NewContactMessageMail($this->message));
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
