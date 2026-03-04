<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Contact Us')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 min-h-screen text-white flex flex-col">

    <header class="border-b border-white/10">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('contact.create') }}" class="font-semibold text-lg tracking-tight">
                ✉️ Contact
            </a>
            @auth
                <a href="{{ route('admin.messages.index') }}"
                    class="text-xs font-semibold text-white/60 hover:text-white border border-white/20 px-3 py-1.5 rounded-lg transition">
                    Admin Panel →
                </a>
            @endauth
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-16">
        @yield('content')
    </main>

    <footer class="border-t border-white/10 text-center text-xs text-white/30 py-5">
        Laravel 12 · Contact Form App · Rate Limited · Queued Notifications
    </footer>

</body>

</html>