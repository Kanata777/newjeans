@extends('layouts.app')

@section('title', 'Albums')

@section('content')

<!-- Hero Header -->
<div class="relative rounded-2xl overflow-hidden mb-10 h-48"
    style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
    <div class="absolute inset-0 opacity-10"
        style="background-image: radial-gradient(circle, #FFD700 1px, transparent 1px); background-size: 25px 25px;">
    </div>
    <div class="absolute inset-0 flex items-center px-10">
        <div>
            <p class="text-yellow-400 font-semibold tracking-widest text-sm uppercase mb-2">🐰 NewJeans</p>
            <h1 class="text-5xl font-bold text-white mb-2">Albums</h1>
            <p class="text-gray-400">Explore all albums from NewJeans</p>
        </div>
    </div>
    <div class="absolute right-10 top-1/2 transform -translate-y-1/2 opacity-20">
        <div class="w-40 h-40 rounded-full border-4 border-yellow-400"></div>
    </div>
    <div class="absolute right-24 top-1/2 transform -translate-y-1/2 opacity-10">
        <div class="w-64 h-64 rounded-full border-4 border-yellow-400"></div>
    </div>
</div>

<!-- Grid Albums -->
<div class="grid grid-cols-4 gap-6">
    @forelse($albums as $item)
    <a href="/albums/{{ $item->id }}"
        class="group relative overflow-hidden rounded-xl border border-zinc-700 hover:border-yellow-400 transition duration-300 bg-zinc-900">

        <!-- Cover -->
        <div class="overflow-hidden h-56 relative">
            @if($item->cover)
            <img src="{{ asset('storage/'.$item->cover) }}"
                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            @else
            <div class="w-full h-full flex items-center justify-center text-6xl"
                style="background: linear-gradient(135deg, #1a1a2e, #0f3460);">💿</div>
            @endif

            <!-- Overlay hover -->
            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition duration-300 flex items-center justify-center">
                <span class="text-white font-bold opacity-0 group-hover:opacity-100 transition duration-300 bg-yellow-400 text-black px-4 py-2 rounded-full text-sm">
                    View Album →
                </span>
            </div>
        </div>

        <!-- Info -->
        <div class="p-4">
            <h3 class="text-white font-bold text-lg uppercase group-hover:text-yellow-400 transition">
                {{ $item->title }}
            </h3>
            <div class="flex justify-between items-center mt-1">
                <p class="text-gray-400 text-sm">{{ $item->release_date ? \Carbon\Carbon::parse($item->release_date)->format('d M Y') : '-' }}</p>
                <span class="text-yellow-400 text-xs">💿 {{ $item->songs->count() ?? 0 }} songs</span>
            </div>
            @if($item->description)
            <p class="text-gray-500 text-xs mt-2 line-clamp-2">{{ $item->description }}</p>
            @endif
        </div>
    </a>
    @empty
    <div class="col-span-4 text-center py-20">
        <p class="text-6xl mb-4">💿</p>
        <p class="text-gray-500">Belum ada album</p>
    </div>
    @endforelse
</div>

<div class="mt-8">{{ $albums->links() }}</div>

@endsection