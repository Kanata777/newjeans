@extends('layouts.admin')

@section('title', 'Add Member')

@section('content')
<div class="flex items-center gap-4 mb-8">
    <a href="/admin/members" class="text-gray-400 hover:text-yellow-400 transition">← Back</a>
    <h1 class="text-3xl font-bold text-yellow-400">Add Member</h1>
</div>

<div class="bg-zinc-900 rounded-xl border border-zinc-700 p-8 max-w-2xl">
    @if($errors->any())
    <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6">
        {{ $errors->first() }}
    </div>
    @endif

    <form method="POST" action="/admin/members" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-400 text-sm mb-2">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                    placeholder="Nama lengkap">
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-2">Stage Name</label>
                <input type="text" name="stage_name" value="{{ old('stage_name') }}"
                    class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                    placeholder="Nama panggung">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-400 text-sm mb-2">Birthdate</label>
                <input type="date" name="birthdate" value="{{ old('birthdate') }}"
                    class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition">
            </div>
            <div>
                <label class="block text-gray-400 text-sm mb-2">Nationality</label>
                <input type="text" name="nationality" value="{{ old('nationality') }}"
                    class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                    placeholder="e.g. Korean">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-400 text-sm mb-2">Position</label>
            <input type="text" name="position" value="{{ old('position') }}"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                placeholder="e.g. Vocalist, Rapper">
        </div>

        <div class="mb-4">
            <label class="block text-gray-400 text-sm mb-2">Bio</label>
            <textarea name="bio" rows="4"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition"
                placeholder="Deskripsi member...">{{ old('bio') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-400 text-sm mb-2">Photo</label>
            <input type="file" name="photo" accept="image/*"
                class="w-full bg-zinc-800 text-white border border-zinc-600 rounded-lg px-4 py-3 focus:outline-none focus:border-yellow-400 transition">
        </div>

        <button type="submit"
            class="bg-yellow-400 hover:bg-yellow-300 text-black font-bold px-8 py-3 rounded-lg transition">
            Save
        </button>
    </form>
</div>
@endsection