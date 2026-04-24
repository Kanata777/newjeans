@extends('layouts.admin')

@section('title', 'Bunnies')

@section('content')

<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-yellow-400">Bunnies</h1>
</div>

<!-- Total -->
<div class="mb-4">
    <p class="text-gray-400 text-sm">{{ $bunnies->total() }} Bunnies registered</p>
</div>

<div class="bg-zinc-900 rounded-xl border border-zinc-700 overflow-hidden">
    <table class="w-full">
        <thead class="bg-zinc-800">
            <tr>
                <th class="text-left px-6 py-4 text-gray-400">No</th>
                <th class="text-left px-6 py-4 text-gray-400">Avatar</th>
                <th class="text-left px-6 py-4 text-gray-400">Name</th>
                <th class="text-left px-6 py-4 text-gray-400">Bio</th>
                <th class="text-left px-6 py-4 text-gray-400">Songs</th>
                <th class="text-left px-6 py-4 text-gray-400">Albums</th>
                <th class="text-left px-6 py-4 text-gray-400">Members</th>
                <th class="text-left px-6 py-4 text-gray-400">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bunnies as $bunny)
            <tr class="border-t border-zinc-700 hover:bg-zinc-800 transition">

                <!-- No -->
                <td class="px-6 py-4 text-gray-300">
                    {{ $loop->iteration }}
                </td>

                <!-- Avatar -->
                <td class="px-6 py-4">
                    <img
                        src="{{ $bunny->avatar ? asset('storage/'.$bunny->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($bunny->name).'&background=FFD700&color=000&size=128' }}"
                        class="w-12 h-12 object-cover rounded-full border-2 border-zinc-700">
                </td>

                <!-- Name -->
                <td class="px-6 py-4 text-white font-semibold">
                    {{ $bunny->name }}
                    @if($bunny->id === auth()->id())
                    <span class="text-xs text-green-400">(You)</span>
                    @endif
                </td>

                <!-- Bio -->
                <td class="px-6 py-4 text-gray-400 text-sm">
                    {{ $bunny->bio ?? 'No bio yet' }}
                </td>

                <!-- Stats -->
                <td class="px-6 py-4 text-yellow-400 font-bold">
                    {{ $bunny->fav_songs }}
                </td>

                <td class="px-6 py-4 text-yellow-400 font-bold">
                    {{ $bunny->fav_albums }}
                </td>

                <td class="px-6 py-4 text-yellow-400 font-bold">
                    {{ $bunny->fav_members }}
                </td>

                <!-- Action -->
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="/admin/bunnies/{{ $bunny->id }}"
                            class="bg-blue-500 hover:bg-blue-400 text-white px-3 py-1 rounded-lg text-sm transition">
                            View
                        </a>
                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                    Belum ada bunnies
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $bunnies->links() }}
</div>

@endsection