@extends('layouts.admin')

@section('title', 'Add Song')

@section('content')
<div class="flex items-center gap-4 mb-8">
    <a href="/admin/songs" class="text-gray-400 hover:text-yellow-400 transition">← Back</a>
    <h1 class="text-3xl font-bold text-yellow-400">Add Song</h1>
</div>

<div class="bg-zinc-900 rounded-xl border border-zinc-700 p-8 max-w-2xl">
    @if($errors->any())
    <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6">
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="/admin/songs" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-400 text-sm mb-2">Album</label>
            <select name="album_id"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition">
                <option value="">Pilih Album</option>
                @foreach($albums as $album)
                <option value="{{ $album->id }}" {{ old('album_id') == $album->id ? 'selected' : '' }}>
                    {{ $album->title }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-400 text-sm mb-2">Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                placeholder="Judul lagu">
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-400 text-sm mb-2">Track Number</label>
                <input type="number" name="track_number" value="{{ old('track_number') }}"
                    class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                    placeholder="1">
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-2">Duration</label>
                <input type="text" name="duration" value="{{ old('duration') }}"
                    class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                    placeholder="3:45">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-400 text-sm mb-2">Cover</label>
            <input type="file" name="cover" accept="image/*"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition">
        </div>

        <button type="submit"
            class="bg-yellow-400 hover:bg-yellow-300 text-black font-bold px-8 py-3 rounded-lg transition">
            Save
        </button>
    </form>
</div>
@endsection