@extends('layouts.app')

@section('title', 'Profile')

@section('content')

@if(session('success'))
<div class="bg-green-500/20 border border-green-500 text-green-400 px-4 py-3 rounded-lg mb-6">
    {{ session('success') }}
</div>
@endif

<!-- Header Banner -->
<div class="relative rounded-2xl overflow-hidden mb-6 h-36"
    style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
    <div class="absolute inset-0 opacity-10"
        style="background-image: radial-gradient(circle, #FFD700 1px, transparent 1px); background-size: 25px 25px;">
    </div>
    <div class="absolute right-10 top-1/2 transform -translate-y-1/2 opacity-20">
        <div class="w-32 h-32 rounded-full border-4 border-yellow-400"></div>
    </div>
</div>

<div class="grid grid-cols-3 gap-6">

    <!-- Kolom Kiri -->
    <div class="col-span-1 space-y-4">

        <!-- Profile Card -->
        <div class="bg-zinc-900 rounded-xl border border-zinc-700 p-6 text-center">
            <!-- Avatar dengan preview -->
            <div class="relative inline-block mb-4">
                <img id="avatar-preview"
                    src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=FFD700&color=000&size=128' }}"
                    class="w-28 h-28 object-cover rounded-full border-4 border-yellow-400 shadow-xl">
                <!-- Edit icon overlay -->
                <label for="avatar-input"
                    class="absolute bottom-0 right-0 bg-yellow-400 hover:bg-yellow-300 text-black w-8 h-8 rounded-full flex items-center justify-center cursor-pointer transition shadow-lg">
                    ✏️
                </label>
            </div>

            <h2 class="text-xl font-bold text-white">{{ auth()->user()->name }}</h2>
            <p class="text-gray-400 text-sm mb-1">{{ auth()->user()->email }}</p>
            @if(auth()->user()->bio)
            <p class="text-gray-300 text-sm mt-2 italic">"{{ auth()->user()->bio }}"</p>
            @endif

            <!-- Stats -->
            <div class="grid grid-cols-3 gap-2 mt-4">
                <div class="bg-zinc-800 rounded-lg p-2 text-center">
                    <p class="text-xl font-bold text-yellow-400">{{ $favoriteSongs->count() }}</p>
                    <p class="text-gray-500 text-xs">Songs</p>
                </div>
                <div class="bg-zinc-800 rounded-lg p-2 text-center">
                    <p class="text-xl font-bold text-yellow-400">{{ $favoriteAlbums->count() }}</p>
                    <p class="text-gray-500 text-xs">Albums</p>
                </div>
                <div class="bg-zinc-800 rounded-lg p-2 text-center">
                    <p class="text-xl font-bold text-yellow-400">{{ $favoriteMembers->count() }}</p>
                    <p class="text-gray-500 text-xs">Members</p>
                </div>
            </div>
        </div>

        <!-- Form Edit -->
        <div class="bg-zinc-900 rounded-xl border border-zinc-700 p-6">
            <h3 class="text-white font-bold mb-4 text-lg">Edit Profile</h3>

            @if($errors->any())
            <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-4 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="/profile" enctype="multipart/form-data" id="profile-form">
                @csrf
                @method('PUT')

                <!-- Hidden file input -->
                <input type="file" id="avatar-input" name="avatar" accept="image/*" class="hidden">

                <div class="mb-3">
                    <label class="block text-gray-400 text-xs mb-1 font-medium">Name</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                        class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400 transition">
                </div>

                <div class="mb-3">
                    <label class="block text-gray-400 text-xs mb-1 font-medium">Bio</label>
                    <textarea name="bio" rows="3"
                        class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400 transition resize-none"
                        placeholder="Ceritakan tentang dirimu...">{{ old('bio', auth()->user()->bio) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="block text-gray-400 text-xs mb-1 font-medium">New Password</label>
                    <input type="password" name="password"
                        class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400 transition"
                        placeholder="Kosongkan jika tidak ganti">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-400 text-xs mb-1 font-medium">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                        class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-yellow-400 transition"
                        placeholder="••••••••">
                </div>

                <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-300 text-black font-bold py-2 rounded-lg transition text-sm">
                    💾 Save Changes
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan - Favorites -->
    <div class="col-span-2 space-y-4">

        <!-- Favorite Songs -->
        <div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-700 flex items-center justify-between">
                <h2 class="text-lg font-bold text-white">❤️ Favorite Songs</h2>
                <span class="bg-yellow-400 text-black text-xs font-bold px-2 py-1 rounded-full">{{ $favoriteSongs->count() }}</span>
            </div>
            @forelse($favoriteSongs as $fav)
            <div class="flex items-center gap-4 px-6 py-3 border-b border-zinc-700/50 hover:bg-zinc-800 transition">
                @if($fav->favoriteable && $fav->favoriteable->cover)
                <img src="{{ asset('storage/'.$fav->favoriteable->cover) }}" class="w-10 h-10 object-cover rounded-lg">
                @else
                <div class="w-10 h-10 bg-zinc-700 rounded-lg flex items-center justify-center">🎵</div>
                @endif
                <div class="flex-1">
                    <a href="/songs/{{ $fav->favoriteable_id }}"
                        class="text-white font-semibold hover:text-yellow-400 transition text-sm">
                        {{ $fav->favoriteable->title ?? '-' }}
                    </a>
                    <p class="text-gray-500 text-xs">{{ $fav->favoriteable->album->title ?? '-' }}</p>
                </div>
                <span class="text-gray-500 text-xs">{{ $fav->favoriteable->duration ?? '-' }}</span>
            </div>
            @empty
            <div class="px-6 py-6 text-center">
                <p class="text-3xl mb-2">🎵</p>
                <p class="text-gray-500 text-sm">Belum ada lagu favorit</p>
                <a href="/songs" class="text-yellow-400 hover:underline text-xs">Explore Songs →</a>
            </div>
            @endforelse
        </div>

        <!-- Favorite Albums -->
        <div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-700 flex items-center justify-between">
                <h2 class="text-lg font-bold text-white">❤️ Favorite Albums</h2>
                <span class="bg-yellow-400 text-black text-xs font-bold px-2 py-1 rounded-full">{{ $favoriteAlbums->count() }}</span>
            </div>
            @forelse($favoriteAlbums as $fav)
            <div class="flex items-center gap-4 px-6 py-3 border-b border-zinc-700/50 hover:bg-zinc-800 transition">
                @if($fav->favoriteable && $fav->favoriteable->cover)
                <img src="{{ asset('storage/'.$fav->favoriteable->cover) }}" class="w-10 h-10 object-cover rounded-lg">
                @else
                <div class="w-10 h-10 bg-zinc-700 rounded-lg flex items-center justify-center">💿</div>
                @endif
                <div class="flex-1">
                    <a href="/albums/{{ $fav->favoriteable_id }}"
                        class="text-white font-semibold hover:text-yellow-400 transition text-sm">
                        {{ $fav->favoriteable->title ?? '-' }}
                    </a>
                    <p class="text-gray-500 text-xs">{{ $fav->favoriteable->release_date ?? '-' }}</p>
                </div>
            </div>
            @empty
            <div class="px-6 py-6 text-center">
                <p class="text-3xl mb-2">💿</p>
                <p class="text-gray-500 text-sm">Belum ada album favorit</p>
                <a href="/albums" class="text-yellow-400 hover:underline text-xs">Explore Albums →</a>
            </div>
            @endforelse
        </div>

        <!-- Favorite Members -->
        <div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-700 flex items-center justify-between">
                <h2 class="text-lg font-bold text-white">❤️ Favorite Members</h2>
                <span class="bg-yellow-400 text-black text-xs font-bold px-2 py-1 rounded-full">{{ $favoriteMembers->count() }}</span>
            </div>
            @forelse($favoriteMembers as $fav)
            <div class="flex items-center gap-4 px-6 py-3 border-b border-zinc-700/50 hover:bg-zinc-800 transition">
                @if($fav->favoriteable && $fav->favoriteable->photo)
                <img src="{{ asset('storage/'.$fav->favoriteable->photo) }}" class="w-10 h-10 object-cover rounded-full border-2 border-yellow-400">
                @else
                <div class="w-10 h-10 bg-zinc-700 rounded-full flex items-center justify-center">🐰</div>
                @endif
                <div class="flex-1">
                    <a href="/members/{{ $fav->favoriteable_id }}"
                        class="text-white font-semibold hover:text-yellow-400 transition text-sm">
                        {{ $fav->favoriteable->stage_name ?? '-' }}
                    </a>
                    <p class="text-gray-500 text-xs">{{ $fav->favoriteable->position ?? '-' }}</p>
                </div>
                <span class="text-gray-500 text-xs">{{ $fav->favoriteable->nationality ?? '-' }}</span>
            </div>
            @empty
            <div class="px-6 py-6 text-center">
                <p class="text-3xl mb-2">🐰</p>
                <p class="text-gray-500 text-sm">Belum ada member favorit</p>
                <a href="/members" class="text-yellow-400 hover:underline text-xs">Explore Members →</a>
            </div>
            @endforelse
        </div>

    </div>
</div>

<!-- Script preview avatar -->
<script>
    const avatarInput = document.getElementById('avatar-input');
    const avatarPreview = document.getElementById('avatar-preview');

    avatarInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                avatarPreview.src = e.target.result;
            }
            reader.readAsDataURL(file);
            // Auto submit form setelah pilih gambar
            // Atau biarkan user klik Save Changes
        }
    });
</script>

@endsection