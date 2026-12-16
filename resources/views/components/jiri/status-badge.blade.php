@props(['status'])

@php
    $labels = [
        'upcoming' => 'À venir',
        'ongoing' => 'En cours',
        'finished' => 'Terminée',
        'archived' => 'Archivée',
    ];
@endphp

<span class="text-sm px-3 py-1 rounded-lg border border-blue-800 text-blue-800">
    {{ $labels[$status] ?? $status }}
</span>
