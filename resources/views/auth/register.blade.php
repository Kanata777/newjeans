<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | NewJeans</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-black min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-yellow-400">🐰 NewJeans</h1>
            <p class="text-gray-400 mt-2">Join the Bunnies!</p>
        </div>

        <!-- Card -->
        <div class="bg-zinc-900 rounded-2xl shadow-2xl p-8 border border-zinc-700">
            <h2 class="text-2xl font-bold text-white mb-6 text-center">Register</h2>

            @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-4">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="/register">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <label class="block text-gray-400 text-sm mb-2">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                        placeholder="Nama kamu">
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-gray-400 text-sm mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                        placeholder="your@email.com">
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block text-gray-400 text-sm mb-2">Password</label>
                    <input type="password" name="password"
                        class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                        placeholder="••••••••">
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label class="block text-gray-400 text-sm mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                        placeholder="••••••••">
                </div>

                <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-300 text-black font-bold py-3 rounded-lg transition duration-300">
                    Register
                </button>
            </form>

            <p class="text-center text-gray-400 mt-6 text-sm">
                Sudah punya akun?
                <a href="/login" class="text-yellow-400 hover:underline font-semibold">Login</a>
            </p>
        </div>
    </div>

</body>

</html>