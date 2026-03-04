@extends('layouts.admin')
@section('title', $message->subject)
@section('page-title', '📨 Message Detail')

@section('content')

    <div class="max-w-4xl">

        {{-- Back + actions --}}
        <div class="flex items-center justify-between mb-5">
            <a href="{{ route('admin.messages.index') }}"
                class="text-sm text-slate-400 hover:text-slate-700 flex items-center gap-1">
                ← Back to inbox
            </a>

            <div class="flex items-center gap-2">
                {{-- Toggle read --}}
                <form method="POST" action="{{ route('admin.messages.toggleRead', $message) }}">
                    @csrf @method('PATCH')
                    <button
                        class="text-sm border border-slate-300 text-slate-600 hover:bg-slate-50 px-4 py-2 rounded-lg transition">
                        {{ $message->read ? '○ Mark unread' : '● Mark read' }}
                    </button>
                </form>

                {{-- Delete --}}
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
                    onsubmit="return confirm('Permanently delete this message?')">
                    @csrf @method('DELETE')
                    <button
                        class="text-sm border border-red-200 text-red-500 hover:bg-red-50 px-4 py-2 rounded-lg transition">
                        🗑 Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-5">

            {{-- Left: message body --}}
            <div class="col-span-2 space-y-4">

                {{-- Message card --}}
                <div class="bg-white border border-slate-200 rounded-2xl p-7">
                    {{-- Header --}}
                    <div class="flex items-start justify-between mb-5">
                        <div>
                            <h1 class="text-xl font-bold text-slate-900 mb-1">{{ $message->subject }}</h1>
                            <div class="flex items-center gap-3 text-sm text-slate-500">
                                <span class="font-semibold text-slate-700">{{ $message->name }}</span>
                                <span>·</span>
                                <a href="mailto:{{ $message->email }}" class="text-blue-500 hover:underline">
                                    {{ $message->email }}
                                </a>
                            </div>
                        </div>

                        @php $color = $message->statusColor(); @endphp
                        <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full
                                            bg-{{ $color }}-100 text-{{ $color }}-700">
                            {{ $message->statusLabel() }}
                        </span>
                    </div>

                    <hr class="border-slate-100 mb-5">

                    {{-- Body --}}
                    <div class="text-slate-700 leading-relaxed whitespace-pre-wrap text-sm">{{ $message->body }}</div>
                </div>

                {{-- Attachment card --}}
                @if ($message->attachment_path)
                    <div class="bg-white border border-slate-200 rounded-2xl p-5">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Attachment</p>

                        @php
                            $ext = strtolower(pathinfo($message->attachment_original_name ?? $message->attachment_path, PATHINFO_EXTENSION));
                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            $url = asset('storage/' . $message->attachment_path);
                        @endphp

                        @if ($isImage)
                            <a href="{{ $url }}" target="_blank">
                                <img src="{{ $url }}" alt="{{ $message->attachment_original_name }}"
                                    class="max-h-64 rounded-xl border border-slate-200 object-contain mb-3">
                            </a>
                        @endif

                        <a href="{{ $url }}" target="_blank" download="{{ $message->attachment_original_name }}"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                            📎 {{ $message->attachment_original_name ?? basename($message->attachment_path) }}
                        </a>
                    </div>
                @endif

                {{-- Meta card --}}
                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Submission details</p>
                    <div class="grid grid-cols-2 gap-x-6 gap-y-2 text-sm">
                        <span class="text-slate-400">Received</span>
                        <span class="font-medium">{{ $message->created_at->format('M j, Y g:i A') }}</span>

                        <span class="text-slate-400">IP Address</span>
                        <span class="font-mono text-xs">{{ $message->ip_address ?? '—' }}</span>

                        <span class="text-slate-400">Read at</span>
                        <span class="font-medium">{{ $message->read_at?->format('M j, Y g:i A') ?? 'Not yet' }}</span>

                        <span class="text-slate-400">User Agent</span>
                        <span
                            class="text-xs text-slate-500 truncate">{{ Str::limit($message->user_agent ?? '—', 50) }}</span>
                    </div>
                </div>
            </div>

            {{-- Right sidebar: status + note --}}
            <div class="space-y-4">

                {{-- Update Status --}}
                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Status</p>
                    <form method="POST" action="{{ route('admin.messages.updateStatus', $message) }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <select name="status"
                            class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
                            @foreach (\App\Models\ContactMessage::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected($message->status === $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit"
                            class="w-full bg-slate-900 hover:bg-slate-700 text-white text-sm font-semibold py-2.5 rounded-xl transition">
                            Update Status
                        </button>
                    </form>
                </div>

                {{-- Quick Reply (mailto link) --}}
                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Quick Reply</p>
                    <a href="mailto:{{ $message->email }}?subject=Re: {{ urlencode($message->subject) }}"
                        class="block w-full text-center bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700 text-sm font-semibold py-2.5 rounded-xl transition">
                        ✉️ Reply via Email
                    </a>
                    <p class="text-xs text-slate-400 mt-2 text-center">Opens your mail client</p>
                </div>

                {{-- Admin Note --}}
                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Internal Note</p>
                    <form method="POST" action="{{ route('admin.messages.saveNote', $message) }}" class="space-y-3">
                        @csrf @method('PATCH')
                        <textarea name="admin_note" rows="4" placeholder="Add a private note…"
                            class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400 resize-none">{{ $message->admin_note }}</textarea>
                        <button type="submit"
                            class="w-full border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold py-2.5 rounded-xl transition">
                            Save Note
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

@endsection