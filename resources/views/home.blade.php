@extends('layouts.app')

@section('title', 'Discover - CineHub')

@section('content')
<div class="px-8 py-6">
    <!-- Section Title -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white mb-2">Discover</h2>
        <div class="flex gap-4 text-sm">
            <a href="#" class="text-pink-500 font-medium border-b-2 border-pink-500 pb-1">Top Movies Last Week</a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors">Top TV Shows Last Week</a>
            <a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center gap-1">
                More
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Movies Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-6">
        @for ($i = 0; $i < 12; $i++)
        <div class="group cursor-pointer">
            <div class="relative aspect-[2/3] rounded-lg overflow-hidden bg-gray-800 mb-3">
                <!-- Image placeholder -->
                <img src="{{ asset('images/placeholder-poster.svg') }}" 
                     alt="Film {{ $i + 1 }}" 
                     class="absolute inset-0 w-full h-full object-cover">
                
                <!-- Rating Badge -->
                <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">
                    {{ rand(70, 99) }}%
                </div>

                <!-- Hover Overlay -->
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-60 transition-all duration-300 flex items-center justify-center">
                    <svg class="w-16 h-16 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                    </svg>
                </div>
            </div>

            <h3 class="text-white font-medium text-sm group-hover:text-pink-500 transition-colors line-clamp-2">
                Film {{ $i + 1 }}
            </h3>
            <p class="text-gray-500 text-xs mt-1">{{ 2018 + rand(0, 7) }}</p>
        </div>
        @endfor
    </div>

    <!-- Featured Banners Section -->
    <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Banner 1 -->
        <div class="relative h-64 rounded-xl overflow-hidden">
            <img src="{{ asset('images/placeholder-banner.svg') }}" 
                 alt="Featured Content" 
                 class="absolute inset-0 w-full h-full object-cover">
        </div>

        <!-- Banner 2 -->
        <div class="relative h-64 rounded-xl overflow-hidden">
            <img src="{{ asset('images/placeholder-banner.svg') }}" 
                 alt="Popular Series" 
                 class="absolute inset-0 w-full h-full object-cover">
        </div>
    </div>

    <!-- Top TV Shows Section -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-white mb-6">Top TV Shows Last Week</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-6">
            @for ($i = 0; $i < 6; $i++)
            <div class="group cursor-pointer">
                <div class="relative aspect-[2/3] rounded-lg overflow-hidden bg-gray-800 mb-3">
                    <img src="{{ asset('images/placeholder-poster.svg') }}" 
                         alt="TV Show {{ $i + 1 }}" 
                         class="absolute inset-0 w-full h-full object-cover">
                    
                    <div class="absolute top-2 left-2 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded">
                        {{ rand(75, 95) }}%
                    </div>

                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-60 transition-all duration-300 flex items-center justify-center">
                        <svg class="w-16 h-16 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                        </svg>
                    </div>
                </div>

                <h3 class="text-white font-medium text-sm group-hover:text-pink-500 transition-colors line-clamp-2">
                    TV Show {{ $i + 1 }}
                </h3>
                <p class="text-gray-500 text-xs mt-1">S{{ rand(1, 5) }} • {{ 2019 + rand(0, 6) }}</p>
            </div>
            @endfor
        </div>
    </div>
</div>
@endsection
