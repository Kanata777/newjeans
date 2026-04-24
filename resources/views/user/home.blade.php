@extends('layouts.app')

@section('title', 'Home')

@section('content')

<!-- Hero Section dengan Carousel Background -->
<!-- Hero Section dengan Slideshow Announcement -->
<div class="relative rounded-2xl overflow-hidden mb-12 h-80">
    <!-- Background carousel dari foto announcement -->
    @foreach($announcements as $index => $item)
    <div class="hero-slide absolute inset-0 transition-opacity duration-1000 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
        @if($item->image)
        <img src="{{ asset('storage/'.$item->image) }}" class="w-full h-full object-cover">
        @else
        <div class="w-full h-full bg-gradient-to-br from-zinc-800 to-zinc-900"></div>
        @endif
        <!-- Overlay -->
        <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(0,0,0,0.85) 40%, rgba(0,0,0,0.2) 100%);"></div>
        <!-- Teks per slide -->
        <div class="absolute inset-0 flex items-center px-12 z-10">
            <div>
                <span class="bg-yellow-400 text-black text-xs font-bold px-3 py-1 rounded-full uppercase mb-3 inline-block">
                    Latest News
                </span>
                <h2 class="text-4xl font-bold text-white mb-2 mt-2">{{ $item->title }}</h2>
                <p class="text-gray-300 text-base mb-6 max-w-lg">{{ Str::limit($item->content, 120) }}</p>
                <div class="flex gap-4">
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Dots indicator -->
    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-2 z-10">
        @foreach($announcements as $index => $item)
        <div class="hero-dot w-2 h-2 rounded-full transition-all duration-300 cursor-pointer {{ $index === 0 ? 'bg-yellow-400 w-6' : 'bg-white/50' }}"></div>
        @endforeach
    </div>
</div>


<!-- Latest Announcements -->
<div class="mb-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-white">Latest Announcements</h2>
    </div>
    <div class="grid grid-cols-3 gap-6">
        @forelse($announcements as $item)
        <div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden hover:border-yellow-400 transition group">
            @if($item->image)
            <div class="overflow-hidden h-48">
                <img src="{{ asset('storage/'.$item->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            </div>
            @endif
            <div class="p-6">
                <p class="text-gray-500 text-xs mb-2">{{ $item->created_at->format('d M Y') }}</p>
                <h3 class="text-white font-bold text-lg mb-2 uppercase">{{ $item->title }}</h3>
                <p class="text-gray-400 text-sm mb-4">{{ Str::limit($item->content, 100) }}</p>
                <a href="/announcements/{{ $item->id }}" class="text-yellow-400 hover:underline text-sm font-medium">Read more →</a>
            </div>
        </div>
        @empty
        <p class="text-gray-500 col-span-3">Belum ada announcement</p>
        @endforelse
    </div>
</div>

<!-- Latest Albums -->
<div class="mb-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-white">Latest Albums</h2>

    </div>
    <div class="grid grid-cols-4 gap-6">
        @forelse($albums as $item)
        <a href="/albums/{{ $item->id }}" class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden hover:border-yellow-400 transition group">
            <div class="overflow-hidden h-48">
                @if($item->cover)
                <img src="{{ asset('storage/'.$item->cover) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                @else
                <div class="w-full h-full bg-zinc-800 flex items-center justify-center text-gray-500 text-4xl">💿</div>
                @endif
            </div>
            <div class="p-4">
                <h3 class="text-white font-bold">{{ $item->title }}</h3>
                <p class="text-gray-400 text-sm">{{ $item->release_date ?? '-' }}</p>
            </div>
        </a>
        @empty
        <p class="text-gray-500 col-span-4">Belum ada album</p>
        @endforelse
    </div>
</div>

<!-- Members Section -->
<!-- Members Section -->
<div class="mb-16">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-white">Members</h2>
    </div>
    <div class="grid grid-cols-4 gap-4">
        @foreach($members as $item)
        <a href="/members/{{ $item->id }}" class="group relative overflow-hidden rounded-2xl h-72 block">
            @if($item->photo)
            <img src="{{ asset('storage/'.$item->photo) }}"
                class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            @else
            <div class="w-full h-full bg-zinc-800 flex items-center justify-center text-6xl">?</div>
            @endif

            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>

            <div class="absolute bottom-0 left-0 right-0 p-5 transform translate-y-2 group-hover:translate-y-0 transition duration-300">
                <span class="bg-yellow-400 text-black text-xs font-bold px-2 py-1 rounded-full mb-2 inline-block">
                    {{ $item->position }}
                </span>
                <h3 class="text-white font-bold text-2xl">{{ $item->stage_name }}</h3>
                <p class="text-gray-300 text-sm">{{ $item->name }}</p>
                <p class="text-yellow-400 text-xs mt-2 opacity-0 group-hover:opacity-100 transition duration-300">
                    View Profile →
                </p>
            </div>
        </a>
        @endforeach
    </div>
</div>

<!-- Hero Carousel Script -->
<!-- Hero Carousel Script -->
<script>
    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroDots = document.querySelectorAll('.hero-dot');
    let heroCurrent = 0;

    function goToHero(index) {
        heroSlides[heroCurrent].classList.replace('opacity-100', 'opacity-0');
        heroDots[heroCurrent].classList.remove('bg-yellow-400', 'w-6');
        heroDots[heroCurrent].classList.add('bg-white/50');

        heroCurrent = index;

        heroSlides[heroCurrent].classList.replace('opacity-0', 'opacity-100');
        heroDots[heroCurrent].classList.remove('bg-white/50');
        heroDots[heroCurrent].classList.add('bg-yellow-400', 'w-6');
    }

    // Klik dots
    heroDots.forEach((dot, i) => {
        dot.addEventListener('click', () => goToHero(i));
    });

    // Auto play setiap 4 detik
    setInterval(() => {
        const next = (heroCurrent + 1) % heroSlides.length;
        goToHero(next);
    }, 4000);
</script>

@endsection