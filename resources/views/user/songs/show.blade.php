@extends('layouts.app')

@section('title', $song->title)

@section('content')
<a href="/songs" class="text-gray-400 hover:text-yellow-400 transition mb-6 inline-block">← Back</a>

<div class="max-w-2xl mx-auto">
    <div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden">
        @if($song->cover)
        <img src="{{ asset('storage/'.$song->cover) }}" class="w-full h-64 object-cover">
        @else
        <div class="w-full h-64 bg-zinc-800 flex items-center justify-center text-8xl">🎵</div>
        @endif

        <div class="p-8">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">{{ $song->title }}</h1>
                    <a href="/albums/{{ $song->album->id }}" class="text-yellow-400 hover:underline">
                        {{ $song->album->title ?? '-' }}
                    </a>
                </div>
                <div class="flex items-center gap-3">
                    <span class="bg-yellow-400 text-black font-bold px-4 py-2 rounded-full text-sm">
                        {{ $song->duration ?? '-' }}
                    </span>
                    <!-- Tombol Favorite -->
                    <button id="fav-btn" onclick="toggleFavorite({{ $song->id }})"
                        class="w-12 h-12 rounded-full border-2 flex items-center justify-center text-xl transition duration-300
                        {{ $song->isFavoritedBy(auth()->id()) ? 'bg-red-500 border-red-500 text-white' : 'border-zinc-600 text-gray-400 hover:border-red-500 hover:text-red-500' }}">
                        ❤️
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mt-6">
                <div class="bg-zinc-800 rounded-lg p-4">
                    <p class="text-gray-400 text-sm">Track Number</p>
                    <p class="text-white font-bold text-xl">{{ $song->track_number ?? '-' }}</p>
                </div>
                <div class="bg-zinc-800 rounded-lg p-4">
                    <p class="text-gray-400 text-sm">Album</p>
                    <p class="text-white font-bold text-xl">{{ $song->album->title ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleFavorite(songId) {
        fetch(`/favorites/song/${songId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                const btn = document.getElementById('fav-btn');
                if (data.status === 'added') {
                    btn.classList.add('bg-red-500', 'border-red-500', 'text-white');
                    btn.classList.remove('border-zinc-600', 'text-gray-400');
                } else {
                    btn.classList.remove('bg-red-500', 'border-red-500', 'text-white');
                    btn.classList.add('border-zinc-600', 'text-gray-400');
                }
            });
    }
</script>
@endsection