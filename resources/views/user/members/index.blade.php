@extends('layouts.app')

@section('title', 'Members')

@section('content')

<!-- Header dengan Carousel -->
<div class="relative mb-10 rounded-2xl overflow-hidden h-64">

    <!-- Slides -->
    @foreach($members as $index => $item)
    @if($item->photo)
    <div class="carousel-slide absolute inset-0 transition-opacity duration-1000 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
        <img src="{{ asset('storage/'.$item->photo) }}"
            class="w-full h-full object-cover">
        <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.3) 100%);"></div>
    </div>
    @endif
    @endforeach

    <!-- Teks overlay -->
    <div class="absolute inset-0 flex items-center px-10 z-10">
        <div>
            <p class="text-yellow-400 font-semibold tracking-widest text-sm uppercase mb-2">🐰 NewJeans</p>
            <h1 class="text-5xl font-bold text-white mb-2">Our Members</h1>
            <p class="text-gray-300 text-lg">Get to know the girls behind NewJeans</p>
        </div>
    </div>

    <!-- Dots indicator -->
    <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-2 z-10">
        @foreach($members as $index => $item)
        @if($item->photo)
        <div class="carousel-dot w-2 h-2 rounded-full transition-all duration-300 {{ $index === 0 ? 'bg-yellow-400 w-6' : 'bg-white/50' }}"></div>
        @endif
        @endforeach
    </div>

    <!-- Member name overlay -->
    <div class="absolute bottom-4 right-6 z-10">
        <p id="carousel-name" class="text-white font-bold text-lg opacity-80"></p>
    </div>
</div>

<!-- Grid Members -->
<div class="grid grid-cols-2 gap-8">
    @forelse($members as $item)
    <a href="/members/{{ $item->id }}"
        class="group relative overflow-hidden rounded-2xl border border-zinc-700 hover:border-yellow-400 transition duration-300 bg-zinc-900">

        @if($item->photo)
        <div class="absolute inset-0 opacity-20 group-hover:opacity-30 transition duration-300"
            style="background-image: url('{{ asset('storage/'.$item->photo) }}'); background-size: cover; background-position: center; filter: blur(8px);">
        </div>
        @endif

        <div class="relative flex items-center gap-8 p-8">
            @if($item->photo)
            <img src="{{ asset('storage/'.$item->photo) }}"
                class="w-48 h-48 object-cover rounded-2xl border-4 border-yellow-400 group-hover:scale-105 transition duration-300 shadow-xl">
            @else
            <div class="w-48 h-48 bg-zinc-700 rounded-2xl flex items-center justify-center text-6xl border-4 border-zinc-600">?</div>
            @endif

            <div class="flex-1">
                <span class="bg-yellow-400 text-black text-xs font-bold px-3 py-1 rounded-full">{{ $item->position }}</span>
                <h2 class="text-4xl font-bold text-white mt-3 mb-1">{{ $item->stage_name }}</h2>
                <p class="text-gray-400 text-lg mb-4">{{ $item->name }}</p>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-zinc-800/80 rounded-lg p-3">
                        <p class="text-gray-500 text-xs">Nationality</p>
                        <p class="text-white font-semibold">{{ $item->nationality }}</p>
                    </div>
                    <div class="bg-zinc-800/80 rounded-lg p-3">
                        <p class="text-gray-500 text-xs">Birthdate</p>
                        <p class="text-white font-semibold">{{ $item->birthdate }}</p>
                    </div>
                </div>
                @if($item->bio)
                <p class="text-gray-400 text-sm mt-4 line-clamp-2">{{ $item->bio }}</p>
                @endif
                <p class="text-yellow-400 text-sm mt-4 font-semibold group-hover:underline">View Profile →</p>
            </div>
        </div>
    </a>
    @empty
    <p class="text-gray-500 col-span-2 text-center py-12">Belum ada member</p>
    @endforelse
</div>

<!-- Bottom decoration -->
<div class="mt-10 text-center">
    <p class="text-gray-600 text-sm">🐰 {{ $members->count() }} Members · NewJeans since 2022</p>
</div>

<!-- Carousel Script -->
<!-- Carousel Script -->
<script>
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const names = [
        @foreach($members as $item)
        "{{ $item->stage_name }}",
        @endforeach
    ];
    let current = 0;

    function goToSlide(index) {
        slides.forEach(s => s.classList.replace('opacity-100', 'opacity-0'));
        dots.forEach(d => {
            d.classList.remove('bg-yellow-400', 'w-6');
            d.classList.add('bg-white/50');
        });

        slides[index].classList.replace('opacity-0', 'opacity-100');
        dots[index].classList.remove('bg-white/50');
        dots[index].classList.add('bg-yellow-400', 'w-6');

        document.getElementById('carousel-name').textContent = names[index];
        current = index;
    }

    setInterval(() => {
        const next = (current + 1) % slides.length;
        goToSlide(next);
    }, 2500);

    document.getElementById('carousel-name').textContent = names[0];
</script>

@endsection