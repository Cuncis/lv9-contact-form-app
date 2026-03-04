<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('title', 'Messages')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }

        .nav-active {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-60 bg-white border-r border-slate-200 flex flex-col min-h-screen sticky top-0 flex-shrink-0">
        <div class="px-5 py-5 border-b border-slate-100">
            <p class="font-bold text-slate-900 text-lg">📬 Admin</p>
            <p class="text-xs text-slate-400 mt-0.5">Contact Inbox</p>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-0.5">
            @php
                $unread = \App\Models\ContactMessage::unread()->count();
            @endphp

            <a href="{{ route('admin.messages.index') }}"
                class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm transition
                      {{ request()->routeIs('admin.messages.index') && !request('filter') ? 'nav-active' : 'text-slate-600 hover:bg-slate-50' }}">
                <span>All Messages</span>
                <span class="text-xs bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">
                    {{ \App\Models\ContactMessage::count() }}
                </span>
            </a>

            <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm transition
                      {{ request('filter') === 'unread' ? 'nav-active' : 'text-slate-600 hover:bg-slate-50' }}">
                <span>Unread</span>
                @if ($unread > 0)
                    <span class="text-xs bg-blue-500 text-white px-2 py-0.5 rounded-full font-semibold">
                        {{ $unread }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.messages.index', ['filter' => 'read']) }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm transition
                      {{ request('filter') === 'read' ? 'nav-active' : 'text-slate-600 hover:bg-slate-50' }}">
                <span>Read</span>
            </a>

            <div class="border-t border-slate-100 my-3"></div>

            @foreach (\App\Models\ContactMessage::STATUSES as $key => $label)
                <a href="{{ route('admin.messages.index', ['status' => $key]) }}" class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition
                              {{ request('status') === $key ? 'nav-active' : 'text-slate-500 hover:bg-slate-50' }}">
                    <span>{{ $label }}</span>
                </a>
            @endforeach

            <div class="border-t border-slate-100 my-3"></div>
            <a href="{{ route('contact.create') }}"
                class="flex items-center gap-2 px-3 py-2 text-sm text-slate-400 hover:text-slate-700 transition">
                ← View Public Form
            </a>
        </nav>

        <div class="px-5 py-4 border-t border-slate-100 text-xs text-slate-400">
            Logged in as<br>
            <span class="font-semibold text-slate-600">{{ auth()->user()->name }}</span>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header
            class="bg-white border-b border-slate-200 px-6 py-4 flex items-center justify-between sticky top-0 z-10">
            <h1 class="font-semibold text-slate-900 text-lg">@yield('page-title', 'Messages')</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm text-slate-400 hover:text-slate-700">Sign out</button>
            </form>
        </header>

        @if (session('success'))
            <div class="mx-6 mt-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

</body>

</html>