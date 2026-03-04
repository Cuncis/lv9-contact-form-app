@extends('layouts.admin')
@section('title', 'Messages')
@section('page-title', '📬 Message Inbox')

@section('content')

{{-- Stats strip --}}
<div class="grid grid-cols-4 gap-4 mb-6">
    @foreach ([
        ['All',       $counts['all'],    'bg-white',          'text-slate-700'],
        ['Unread',    $counts['unread'], 'bg-blue-50',        'text-blue-700'],
        ['Read',      $counts['read'],   'bg-emerald-50',     'text-emerald-700'],
        ['New Today', \App\Models\ContactMessage::whereDate('created_at', today())->count(), 'bg-amber-50', 'text-amber-700'],
    ] as [$label, $count, $bg, $color])
        <div class="{{ $bg }} border border-slate-200 rounded-xl p-4 flex items-center justify-between">
            <span class="text-sm font-medium text-slate-500">{{ $label }}</span>
            <span class="font-bold text-xl {{ $color }}">{{ $count }}</span>
        </div>
    @endforeach
</div>

{{-- Search + filters --}}
<form method="GET" action="{{ route('admin.messages.index') }}"
      class="bg-white border border-slate-200 rounded-xl p-4 mb-4 flex flex-wrap gap-3 items-end">

    <div class="flex-1 min-w-48">
        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Search</label>
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Name, email, subject…"
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-400">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Filter</label>
        <select name="filter" class="border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
            <option value=""     @selected(!$filter || $filter === 'all')>All</option>
            <option value="unread" @selected($filter === 'unread')>Unread</option>
            <option value="read"   @selected($filter === 'read')>Read</option>
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Status</label>
        <select name="status" class="border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-slate-400">
            <option value="">All statuses</option>
            @foreach (\App\Models\ContactMessage::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="bg-slate-900 hover:bg-slate-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
        Filter
    </button>
    @if ($search || $filter || $status)
        <a href="{{ route('admin.messages.index') }}"
           class="border border-slate-300 text-slate-500 text-sm px-4 py-2 rounded-lg hover:bg-slate-50 transition">
            Clear
        </a>
    @endif
</form>

{{-- Bulk action form wraps the table --}}
<form id="bulk-form" method="POST" action="{{ route('admin.messages.bulk') }}">
    @csrf

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">

    {{-- Bulk toolbar --}}
    <div class="flex items-center justify-between px-5 py-3 border-b border-slate-100 bg-slate-50">
        <div class="flex items-center gap-3">
            <input type="checkbox" id="select-all"
                   class="w-4 h-4 accent-slate-900 cursor-pointer"
                   onchange="document.querySelectorAll('.row-check').forEach(c => c.checked = this.checked)">
            <label for="select-all" class="text-xs text-slate-500 cursor-pointer select-none">Select all</label>
        </div>
        <div class="flex items-center gap-2">
            <select name="action" class="border border-slate-300 rounded-lg px-3 py-1.5 text-xs bg-white focus:outline-none">
                <option value="">Bulk action…</option>
                <option value="read">Mark read</option>
                <option value="unread">Mark unread</option>
                <option value="archive">Archive</option>
                <option value="delete">Delete</option>
            </select>
            <button type="submit"
                    onclick="return confirm('Apply bulk action to selected?')"
                    class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold px-4 py-1.5 rounded-lg transition">
                Apply
            </button>
        </div>
    </div>

    {{-- Table --}}
    <table class="w-full text-sm">
        <thead class="text-xs font-semibold text-slate-400 uppercase tracking-wider bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="px-4 py-3 w-8"></th>
                <th class="text-left px-4 py-3">Sender</th>
                <th class="text-left px-4 py-3">Subject</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-left px-4 py-3">Received</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($messages as $message)
                <tr class="hover:bg-slate-50 transition {{ !$message->read ? 'bg-blue-50/40' : '' }} group">
                    <td class="px-4 py-3">
                        <input type="checkbox" name="ids[]" value="{{ $message->id }}"
                               class="row-check w-4 h-4 accent-slate-900 cursor-pointer">
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2">
                            {{-- Unread dot --}}
                            @if (!$message->read)
                                <div class="w-2 h-2 rounded-full bg-blue-500 flex-shrink-0"></div>
                            @else
                                <div class="w-2 h-2 flex-shrink-0"></div>
                            @endif
                            <div>
                                <p class="font-semibold text-slate-800 {{ !$message->read ? 'font-bold' : '' }}">
                                    {{ $message->name }}
                                </p>
                                <p class="text-xs text-slate-400">{{ $message->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4">
                        <a href="{{ route('admin.messages.show', $message) }}"
                           class="text-slate-700 hover:text-slate-900 hover:underline line-clamp-1 font-medium">
                            {{ $message->subject }}
                        </a>
                        <p class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ Str::limit($message->body, 60) }}</p>
                    </td>
                    <td class="px-4 py-4">
                        @php $color = $message->statusColor(); @endphp
                        <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full
                            bg-{{ $color }}-100 text-{{ $color }}-700">
                            {{ $message->statusLabel() }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-xs text-slate-400 whitespace-nowrap">
                        {{ $message->created_at->diffForHumans() }}
                    </td>
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition">
                            <a href="{{ route('admin.messages.show', $message) }}"
                               class="text-xs text-blue-500 hover:underline">View</a>

                            {{-- Toggle read --}}
                            <form method="POST" action="{{ route('admin.messages.toggleRead', $message) }}">
                                @csrf @method('PATCH')
                                <button class="text-xs text-slate-400 hover:text-slate-700">
                                    {{ $message->read ? 'Unread' : 'Read' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-16 text-center text-slate-400">
                        <p class="text-4xl mb-3">📭</p>
                        <p>No messages found.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($messages->hasPages())
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $messages->links() }}
        </div>
    @endif
</div>
</form>

@endsection