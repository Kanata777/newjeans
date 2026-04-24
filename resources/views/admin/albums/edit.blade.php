@extends('layouts.admin')

@section('title', 'Edit Album')

@section('content')
<div class="flex items-center gap-4 mb-8">
    <a href="/admin/albums" class="text-gray-400 hover:text-yellow-400 transition">← Back</a>
    <h1 class="text-3xl font-bold text-yellow-400">Edit Album</h1>
</div>

<div class="bg-zinc-900 rounded-xl border border-zinc-700 p-8 max-w-2xl">
    @if($errors->any())
    <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6">
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="/admin/albums/{{ $album->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-400 text-sm mb-2">Title</label>
            <input type="text" name="title" value="{{ old('title', $album->title) }}"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition">
        </div>

        <div class="mb-4">
            <label class="block text-gray-400 text-sm mb-2">Description</label>
            <textarea name="description" rows="4"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition">{{ old('description', $album->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-400 text-sm mb-2">Release Date</label>
            <input type="date" name="release_date" value="{{ old('release_date', $album->release_date) }}"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition">
        </div>

        <div class="mb-6">
            <label class="block text-gray-400 text-sm mb-2">Cover</label>
            @if($album->cover)
            <img src="{{ asset('storage/'.$album->cover) }}" class="w-32 h-32 object-cover rounded-lg mb-3">
            @endif
            <input type="file" name="cover" accept="image/*"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition">
        </div>

        <button type="submit"
            class="bg-yellow-400 hover:bg-yellow-300 text-black font-bold px-8 py-3 rounded-lg transition">
            Update
        </button>
    </form>
</div>
@endsection