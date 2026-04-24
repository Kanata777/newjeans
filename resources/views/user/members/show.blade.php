@extends('layouts.app')

@section('title', $member->stage_name)

@section('content')
<a href="/members" class="text-gray-400 hover:text-yellow-400 transition mb-6 inline-block">← Back</a>

<div class="max-w-2xl mx-auto bg-zinc-900 rounded-xl border border-zinc-700 p-8">
    <div class="flex gap-8 items-center mb-6">
        @if($member->photo)
        <img src="{{ asset('storage/'.$member->photo) }}" class="w-32 h-32 object-cover rounded-full border-4 border-yellow-400">
        @endif
        <div class="flex-1">
            <h1 class="text-4xl font-bold text-white">{{ $member->stage_name }}</h1>
            <p class="text-gray-400">{{ $member->name }}</p>
            <span class="bg-yellow-400 text-black text-xs font-bold px-3 py-1 rounded-full mt-2 inline-block">{{ $member->position }}</span>

            <!-- Tombol Favorite -->
            <div class="mt-4">
                <button id="fav-member-btn" onclick="toggleMemberFavorite({{ $member->id }})"
                    class="flex items-center gap-2 px-6 py-2 rounded-xl border-2 font-bold transition duration-300
                    {{ $member->isFavoritedBy(auth()->id()) ? 'bg-red-500 border-red-500 text-white' : 'border-zinc-600 text-gray-400 hover:border-red-500 hover:text-red-500' }}">
                    ❤️ {{ $member->isFavoritedBy(auth()->id()) ? 'Favorited' : 'Add to Favorite' }}
                </button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-zinc-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Birthdate</p>
            <p class="text-white font-semibold">{{ $member->birthdate }}</p>
        </div>
        <div class="bg-zinc-800 rounded-lg p-4">
            <p class="text-gray-400 text-sm">Nationality</p>
            <p class="text-white font-semibold">{{ $member->nationality }}</p>
        </div>
    </div>

    @if($member->bio)
    <div class="bg-zinc-800 rounded-lg p-4">
        <p class="text-gray-400 text-sm mb-2">Bio</p>
        <p class="text-gray-300">{{ $member->bio }}</p>
    </div>
    @endif
</div>

<script>
    function toggleMemberFavorite(memberId) {
        fetch(`/favorites/member/${memberId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                const btn = document.getElementById('fav-member-btn');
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