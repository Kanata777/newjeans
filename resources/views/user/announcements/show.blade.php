@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
<a href="/announcements" class="text-gray-400 hover:text-yellow-400 transition mb-6 inline-block">← Back</a>

<div class="max-w-3xl mx-auto">
    @if($announcement->image)
    <img src="{{ asset('storage/'.$announcement->image) }}" class="w-full h-64 object-cover rounded-xl mb-8">
    @endif
    <p class="text-gray-500 text-sm mb-2">{{ $announcement->created_at->format('d M Y') }}</p>
    <h1 class="text-4xl font-bold text-white mb-6">{{ $announcement->title }}</h1>
    <p class="text-gray-300 leading-relaxed">{{ $announcement->content }}</p>
</div>
@endsection