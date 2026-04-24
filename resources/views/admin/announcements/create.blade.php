@extends('layouts.admin')

@section('title', 'Add Announcement')

@section('content')
<div class="flex items-center gap-4 mb-8">
    <a href="/admin/announcements" class="text-gray-400 hover:text-yellow-400 transition">← Back</a>
    <h1 class="text-3xl font-bold text-yellow-400">Add Announcement</h1>
</div>

<div class="bg-zinc-900 rounded-xl border border-zinc-700 p-8 max-w-2xl">
    @if($errors->any())
    <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6">
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="/admin/announcements" enctype="multipart/form-data">
        @csrf

        <div class="mb-6">
            <label class="block text-gray-400 text-sm mb-2">Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                placeholder="Judul announcement">
        </div>

        <div class="mb-6">
            <label class="block text-gray-400 text-sm mb-2">Content</label>
            <textarea name="content" rows="5"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                placeholder="Isi konten...">{{ old('content') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-400 text-sm mb-2">Image</label>
            <input type="file" name="image" accept="image/*"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition">
        </div>

        <button type="submit"
            class="bg-yellow-400 hover:bg-yellow-300 text-black font-bold px-8 py-3 rounded-lg transition">
            Save
        </button>
    </form>
</div>
@endsection