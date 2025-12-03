@extends('layouts.app')

@section('title', $film->titre ?? 'Lecteur')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-900 py-6">
    <div class="w-full max-w-5xl px-4">
        <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg">
            <div class="p-4 border-b border-gray-700 flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-semibold text-white">{{ $film->titre }}</h1>
                    <p class="text-sm text-gray-400">{{ $film->realisateur ?? '' }} • {{ $film->date_sortie ?? '' }}</p>
                </div>
                <div>
                    <a href="{{ route('films.show', $film->id) }}" class="text-sm text-gray-300 hover:text-white">Retour</a>
                </div>
            </div>

            <div class="bg-black">
                @if(!empty($videoUrl))
                    <video id="player" controls class="w-full h-auto bg-black cursor-pointer" poster="{{ $film->image ? asset('images/posters/' . $film->image) : asset('images/placeholder-poster.svg') }}">
                        <source src="{{ $videoUrl }}" type="video/mp4">
                        Votre navigateur ne supporte pas la lecture vidéo.
                    </video>
                @else
                    <div class="p-8 text-center text-gray-400">Aucune vidéo disponible pour ce film.</div>
                @endif
            </div>

            <div class="p-4">
                <h2 class="text-lg text-white font-medium mb-2">Synopsis</h2>
                <p class="text-gray-300 whitespace-pre-line">{{ $film->synopsis }}</p>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Style minimal pour le lecteur */
    video::-webkit-media-controls { background: rgba(0,0,0,0.6); }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const vid = document.getElementById('player');
        if (!vid) return;

        vid.addEventListener('click', function () {
            if (vid.paused) vid.play(); else vid.pause();
        });

        vid.addEventListener('dblclick', function () {
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                vid.requestFullscreen?.();
            }
        });
    });
</script>
@endpush
@endsection
