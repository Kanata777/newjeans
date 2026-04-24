<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin NewJeans</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-zinc-950 text-white min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-zinc-900 border-r border-zinc-700 min-h-screen p-6 flex flex-col">
        <h1 class="text-2xl font-bold text-yellow-400 mb-8">🐰 Admin Panel</h1>
        <nav class="flex flex-col gap-2 flex-1">
            <a href="/admin/dashboard"
                class="px-4 py-2 rounded-lg transition {{ request()->is('admin/dashboard') ? 'bg-yellow-400 text-black font-bold' : 'text-gray-300 hover:text-yellow-400 hover:bg-zinc-800' }}">
                Dashboard
            </a>
            <a href="/admin/announcements"
                class="px-4 py-2 rounded-lg transition {{ request()->is('admin/announcements*') ? 'bg-yellow-400 text-black font-bold' : 'text-gray-300 hover:text-yellow-400 hover:bg-zinc-800' }}">
                Announcements
            </a>
            <a href="/admin/albums"
                class="px-4 py-2 rounded-lg transition {{ request()->is('admin/albums*') ? 'bg-yellow-400 text-black font-bold' : 'text-gray-300 hover:text-yellow-400 hover:bg-zinc-800' }}">
                Albums
            </a>
            <a href="/admin/songs"
                class="px-4 py-2 rounded-lg transition {{ request()->is('admin/songs*') ? 'bg-yellow-400 text-black font-bold' : 'text-gray-300 hover:text-yellow-400 hover:bg-zinc-800' }}">
                Songs
            </a>
            <a href="/admin/members"
                class="px-4 py-2 rounded-lg transition {{ request()->is('admin/members*') ? 'bg-yellow-400 text-black font-bold' : 'text-gray-300 hover:text-yellow-400 hover:bg-zinc-800' }}">
                Members
            </a>
            <a href="/admin/bunnies"
                class="px-4 py-2 rounded-lg transition {{ request()->is('admin/bunnies*') ? 'bg-yellow-400 text-black font-bold' : 'text-gray-300 hover:text-yellow-400 hover:bg-zinc-800' }}">
                Bunnies
            </a>
        </nav>
        <div class="mt-8">
            <p class="text-gray-500 text-xs mb-3">Logged in as Admin</p>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-300 text-black font-bold px-4 py-2 rounded-lg transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Content -->
    <main class="flex-1 p-8 overflow-auto">
        @yield('content')
    </main>

</body>

</html>