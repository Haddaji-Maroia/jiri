@props(['project'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl p-5']) }}>
    <div class="flex justify-between items-start gap-3 mb-2">
        <h3 class="font-semibold">{{ $project->name }}</h3>
        <span class="text-sm bg-blue-50 text-blue-800 px-2 py-0.5 rounded">
            {{ number_format($project->pivot->percentage / 100, 2) }}
        </span>
    </div>
    <p class="text-gray-600 text-sm line-clamp-2">{{ $project->description }}</p>
    @if ($slot->isNotEmpty())
        <div class="ml-auto flex items-center gap-2 shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
