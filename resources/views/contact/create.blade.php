@extends('layouts.public')
@section('title', 'Contact Us')

@section('content')

    <div class="w-full max-w-lg">

        {{-- Header --}}
        <div class="text-center mb-10">
            <div
                class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 text-2xl mb-5">
                ✉️
            </div>
            <h1 class="text-3xl font-bold tracking-tight mb-2">Get in Touch</h1>
            <p class="text-white/50 text-sm">We'll get back to you within 24 hours.</p>
        </div>

        {{-- Rate limit error --}}
        @if ($errors->has('rate_limit'))
            <div class="bg-red-500/20 border border-red-400/40 text-red-200 rounded-xl px-5 py-4 mb-6 text-sm">
                ⏱ {{ $errors->first('rate_limit') }}
            </div>
        @endif

        {{-- Form --}}
        <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-7">
            <form action="{{ route('contact.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                {{-- Honeypot: hidden field bots will fill, humans won't see --}}
                <div style="position: absolute; left: -9999px; opacity: 0; pointer-events: none;" aria-hidden="true"
                    tabindex="-1">
                    <input type="text" name="hp_field" value="" autocomplete="off">
                </div>

                {{-- Name + Email --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-white/60 uppercase tracking-wider mb-1.5">Name
                            *</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Jane Smith" class="w-full bg-white/10 border rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-white/40 transition
                                          {{ $errors->has('name') ? 'border-red-400/60' : 'border-white/20' }}">
                        @error('name')
                            <p class="text-red-300 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white/60 uppercase tracking-wider mb-1.5">Email
                            *</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" class="w-full bg-white/10 border rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-white/40 transition
                                          {{ $errors->has('email') ? 'border-red-400/60' : 'border-white/20' }}">
                        @error('email')
                            <p class="text-red-300 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Subject --}}
                <div>
                    <label class="block text-xs font-semibold text-white/60 uppercase tracking-wider mb-1.5">Subject
                        *</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" placeholder="How can we help?" class="w-full bg-white/10 border rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-white/40 transition
                                      {{ $errors->has('subject') ? 'border-red-400/60' : 'border-white/20' }}">
                    @error('subject')
                        <p class="text-red-300 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Body --}}
                <div>
                    <label class="block text-xs font-semibold text-white/60 uppercase tracking-wider mb-1.5">
                        Message * <span class="font-normal normal-case text-white/30">(min 10 chars)</span>
                    </label>
                    <textarea name="body" rows="5" placeholder="Tell us what you need..."
                        class="w-full bg-white/10 border rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/30 focus:outline-none focus:ring-2 focus:ring-white/40 transition resize-none
                                         {{ $errors->has('body') ? 'border-red-400/60' : 'border-white/20' }}">{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-red-300 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Attachment (optional) --}}
                <div>
                    <label class="block text-xs font-semibold text-white/60 uppercase tracking-wider mb-1.5">
                        Attachment <span class="font-normal normal-case text-white/30">(optional, max 5 MB)</span>
                    </label>
                    <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.txt,.zip"
                        class="w-full text-sm text-white/70 file:mr-4 file:py-2 file:px-4
                                   file:rounded-lg file:border-0 file:text-xs file:font-semibold
                                   file:bg-white/20 file:text-white hover:file:bg-white/30 transition
                                   {{ $errors->has('attachment') ? 'border border-red-400/60 rounded-xl p-1' : '' }}">
                    @error('attachment')
                        <p class="text-red-300 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-white text-slate-900 font-bold text-sm py-3 rounded-xl hover:bg-white/90 active:scale-[0.99] transition-all">
                    Send Message →
                </button>

                <p class="text-center text-xs text-white/30">
                    Rate limited to 3 submissions per 10 minutes per IP.
                </p>
            </form>
        </div>
    </div>

@endsection