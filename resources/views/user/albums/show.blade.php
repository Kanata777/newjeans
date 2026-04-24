@extends('layouts.app')

@section('title', $album->title)

@section('content')
<a href="/albums" class="text-gray-400 hover:text-yellow-400 transition mb-6 inline-block">← Back</a>

<div class="flex gap-8 mb-12">
    @if($album->cover)
    <img src="{{ asset('storage/'.$album->cover) }}" class="w-48 h-48 object-cover rounded-xl shadow-xl">
    @endif
    <div class="flex-1">
        <h1 class="text-4xl font-bold text-white mb-2">{{ $album->title }}</h1>
        <p class="text-gray-400 mb-2">{{ $album->release_date ? \Carbon\Carbon::parse($album->release_date)->format('d M Y') : '-' }}</p>
        <p class="text-gray-300 mb-4">{{ $album->description }}</p>

        <!-- Tombol Favorite Album -->
        <button id="fav-album-btn" onclick="toggleAlbumFavorite({{ $album->id }})"
            class="flex items-center gap-2 px-6 py-3 rounded-xl border-2 font-bold transition duration-300
            {{ $album->isFavoritedBy(auth()->id()) ? 'bg-red-500 border-red-500 text-white' : 'border-zinc-600 text-gray-400 hover:border-red-500 hover:text-red-500' }}">
            ❤️ {{ $album->isFavoritedBy(auth()->id()) ? 'Favorited' : 'Add to Favorite' }}
        </button>
    </div>
</div>

<h2 class="text-2xl font-bold text-yellow-400 mb-6">Track List</h2>
<div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden">
    @forelse($album->songs as $song)
    <div class="flex items-center gap-4 px-6 py-4 border-b border-zinc-700 hover:bg-zinc-800 transition">
        <span class="text-gray-500 w-8">{{ $song->track_number ?? '-' }}</span>
        @if($song->cover)
        <img src="{{ asset('storage/'.$song->cover) }}" class="w-12 h-12 object-cover rounded-lg">
        @endif
        <a href="/songs/{{ $song->id }}" class="text-white font-semibold flex-1 hover:text-yellow-400 transition">
            {{ $song->title }}
        </a>
        <span class="text-gray-400 text-sm">{{ $song->duration ?? '-' }}</span>
    </div>
    @empty
    <p class="text-gray-500 px-6 py-8 text-center">Belum ada lagu</p>
    @endforelse
</div>

<script>
    function toggleAlbumFavorite(albumId) {
        fetch(`/favorites/album/${albumId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                const btn = document.getElementById('fav-album-btn');
                if (data.status === 'added') {
                    btn.classList.add('bg-red-500', 'border-red-500', 'text-white');
                    btn.classList.remove('border-zinc-600', 'text-gray-400');
                    btn.innerHTML = '❤️ Favorited';
                } else {
                    btn.classList.remove('bg-red-500', 'border-red-500', 'text-white');
                    btn.classList.add('border-zinc-600', 'text-gray-400');
                    btn.innerHTML = '❤️ Add to Favorite';
                }
            });
    }
</script>
@endsection