<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | NewJeans</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen text-white"
    style="background: linear-gradient(180deg, #0d0d0d 0%, #111827 100%);">

    <!-- Navbar -->
    <nav class="bg-zinc-900 border-b border-zinc-700 px-6 py-4 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/home" class="text-2xl font-bold text-yellow-400">🐰 NewJeans</a>
            <div class="flex items-center gap-6">
                <a href="/home" class="transition {{ request()->is('home') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400' }}">Home</a>
                <a href="/announcements" class="transition {{ request()->is('announcements*') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400' }}">Announcement</a>
                <a href="/albums" class="transition {{ request()->is('albums*') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400' }}">Albums</a>
                <a href="/members" class="transition {{ request()->is('members*') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400' }}">Members</a>
                <a href="/songs" class="transition {{ request()->is('songs*') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400' }}">Songs</a>

                <a href="/profile" class="transition {{ request()->is('profile') ? 'text-yellow-400 font-bold' : 'text-gray-300 hover:text-yellow-400' }}">
                    @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/'.auth()->user()->avatar) }}" class="w-8 h-8 rounded-full object-cover inline-block mr-1">
                    @endif
                    {{ auth()->user()->name }}
                </a>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="bg-yellow-400 hover:bg-yellow-300 text-black font-bold px-4 py-2 rounded-lg transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        @yield('content')
    </main>

</body>

</html>