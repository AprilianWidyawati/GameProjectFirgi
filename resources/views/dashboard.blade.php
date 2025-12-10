@extends('layouts.app')

@section('content')
<div class="container mx-auto py-10">

    <!-- BIG FEATURED GAMES -->
    <h2 class="text-3xl font-bold text-white mb-6">Featured Games</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        @foreach($games->take(4) as $game)
        <div class="bg-bg-gradient-to-b from-gray-900 via-gray-700 to-yellow-900 rounded-xl shadow hover:shadow-lg transition overflow-hidden">
            <img src="{{ $game->cover ? asset('storage/'.$game->cover) : 'https://via.placeholder.com/400x200' }}" class="w-full h-auto object-contain">
            <div class="p-4">
                <h3 class="text-lg font-bold text-white">{{ $game->title }}</h3>
<p class="text-sm text-gray-200">By {{ $game->developer }}</p>
@if(!empty($game->genres))
<p class="text-xs text-gray-300 mt-1">Genre: {{ implode(', ', $game->genres) }}</p>
@endif
<p class="mt-2 text-gray-100 text-sm">{{ Str::limit($game->description, 80) }}</p>

                <div class="mt-4">
                    <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Install</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- SMALLER GAMES -->
     <h2 class="text-2xl font-bold text-white mb-4">More Games</h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @foreach($games->skip(4) as $game)
        <div class="bg-gradient-to-b from-gray-900 via-gray-700 to-yellow-900 rounded shadow hover:shadow-md overflow-hidden text-center p-2">
            <img src="{{ $game->cover ? asset('storage/'.$game->cover) : 'https://via.placeholder.com/200x100' }}" class="w-full h-auto object-contain mb-2">
            <h4 class="text-sm font-bold text-white">{{ $game->title }}</h4>
@if(!empty($game->genres))
<p class="text-xs text-gray-300">{{ implode(', ', $game->genres) }}</p>
@endif

        </div>
        @endforeach
    </div>

</div>
@endsection
