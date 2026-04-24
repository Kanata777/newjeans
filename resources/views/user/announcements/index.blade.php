@extends('layouts.app')

@section('title', 'Announcements')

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
            <h1 class="text-5xl font-bold text-white mb-2">Announcements</h1>
            <p class="text-gray-400">Stay updated with the latest news from NewJeans</p>
        </div>
    </div>
    <!-- Dekorasi lingkaran -->
    <div class="absolute right-10 top-1/2 transform -translate-y-1/2 opacity-20">
        <div class="w-40 h-40 rounded-full border-4 border-yellow-400"></div>
    </div>
    <div class="absolute right-24 top-1/2 transform -translate-y-1/2 opacity-10">
        <div class="w-64 h-64 rounded-full border-4 border-yellow-400"></div>
    </div>
</div>

<!-- Total count -->
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-400 text-sm">Showing {{ $announcements->count() }} announcements</p>
</div>

<!-- Grid Announcements -->
<div class="grid grid-cols-3 gap-6">
    @forelse($announcements as $item)
    <div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden hover:border-yellow-400 transition group">
        <!-- Gambar -->
        <div class="overflow-hidden h-52 relative">
            @if($item->image)
            <img src="{{ asset('storage/'.$item->image) }}"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            @else
            <div class="w-full h-full flex items-center justify-center text-6xl"
                style="background: linear-gradient(135deg, #1a1a2e, #0f3460);">📢</div>
            @endif
            <!-- Badge tanggal -->
            <div class="absolute top-3 left-3 bg-black/70 backdrop-blur-sm text-white text-xs px-3 py-1 rounded-full">
                {{ $item->created_at->format('d M Y') }}
            </div>
        </div>

        <!-- Konten -->
        <div class="p-6">
            <h3 class="text-white font-bold text-lg mb-2 uppercase group-hover:text-yellow-400 transition">
                {{ $item->title }}
            </h3>
            <p class="text-gray-400 text-sm mb-4 leading-relaxed">
                {{ Str::limit($item->content, 120) }}
            </p>
            <a href="/announcements/{{ $item->id }}"
                class="inline-flex items-center gap-2 text-yellow-400 hover:underline text-sm font-medium">
                Read more →
            </a>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-20">
        <p class="text-6xl mb-4">📢</p>
        <p class="text-gray-500">Belum ada announcement</p>
    </div>
    @endforelse
</div>

<div class="mt-8">{{ $announcements->links() }}</div>

@endsection