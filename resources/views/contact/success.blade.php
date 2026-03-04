@extends('layouts.public')
@section('title', 'Message Sent')

@section('content')

    <div class="text-center max-w-md">
        <div
            class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-4xl mb-7">
            ✅
        </div>
        <h1 class="text-3xl font-bold tracking-tight mb-3">Message Sent!</h1>
        <p class="text-white/50 leading-relaxed mb-8">
            Thank you for reaching out. We've received your message and will
            get back to you within 24 hours.
        </p>

        <div
            class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-5 text-sm text-white/50 mb-8 text-left space-y-2">
            <div class="flex items-center gap-2">
                <span class="text-emerald-400">✓</span> Saved to our database
            </div>
            <div class="flex items-center gap-2">
                <span class="text-emerald-400">✓</span> Admin notified via email (queued job)
            </div>
            <div class="flex items-center gap-2">
                <span class="text-emerald-400">✓</span> Rate limit counter incremented
            </div>
        </div>

        <a href="{{ route('contact.create') }}"
            class="inline-block border border-white/20 text-white/70 hover:text-white hover:border-white/40 text-sm px-6 py-2.5 rounded-xl transition">
            ← Send another message
        </a>
    </div>

@endsection