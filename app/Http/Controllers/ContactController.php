<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Jobs\NotifyAdminJob;
use App\Mail\ContactAutoReplyMail;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

use function Ramsey\Uuid\v1;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact.create');
    }

    public function store(ContactFormRequest $request)
    {
        $rateLimitKey = 'contact|' . $request->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, maxAttempts: 3)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);
            return response()->json([
                'message' => "Too many attempts. Please try again in {$seconds} seconds."
            ], 429);
        }

        RateLimiter::hit($rateLimitKey, 600); // 10 minutes decay

        if ($request->filled('hp_field')) {
            // Honeypot field is filled, likely a bot. Silently ignore.
            return redirect()->route('contact.success');
        }

        $attachmentPath = null;
        $attachmentOriginalName = null;
        if ($request->hasFile('attachment') && $request->file('attachment')->isValid()) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('attachments', 'public');
            $attachmentOriginalName = $file->getClientOriginalName();
        }

        $message = ContactMessage::create([
            ...$request->safe()->except('attachment'),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => ContactMessage::STATUS_NEW,
            'attachment_path' => $attachmentPath,
            'attachment_original_name' => $attachmentOriginalName,
        ]);

        $admins = \App\Models\User::where('is_admin', true)
            ->where('notify_on_contact', true)
            ->get();

        foreach ($admins as $admin) {
            NotifyAdminJob::dispatch($message, $admin->email);
        }

        // Send auto-reply confirmation to the submitter
        Mail::to($message->email, $message->name)
            ->queue(new ContactAutoReplyMail($message));

        return redirect()->route('contact.success');
    }

    public function success(Request $request)
    {
        return view('contact.success');
    }
}
