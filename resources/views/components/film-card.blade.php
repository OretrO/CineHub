@props(['film'])

<div style="border: 1px solid #ccc; border-radius: 8px; padding: 16px; margin-bottom: 24px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <h2 style="margin-top: 0; font-size: 1.5em; color: #333;">{{ $film->titre }}</h2>

    <div style="margin-bottom: 12px; color: #555;">
        <strong>Date de sortie :</strong> {{ $film->date_sortie->format('d/m/Y') }} <br>
        <strong>Durée :</strong> {{ $film->duree }} minutes <br>
        <strong>Note :</strong> {{ $film->note }} / 5
    </div>

    <p style="color: #666; line-height: 1.6;">
        {{ \Illuminate\Support\Str::limit($film->synopsis, 250, '...') }}
    </p>

</div>

