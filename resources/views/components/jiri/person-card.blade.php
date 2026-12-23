@props(['contact', 'color' => 'bg-blue-50 text-blue-800'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg p-3 flex items-center gap-3']) }}>
    <div class="w-9 h-9 rounded-full flex items-center justify-center {{ $color }}">
        <span class="text-xs font-semibold">
            {{ substr($contact->firstname, 0, 1) }}{{ substr($contact->lastname, 0, 1) }}
        </span>
    </div>
    <div class="min-w-0">
        <h3 class="font-medium">{{ $contact->lastname }} {{ $contact->firstname }}</h3>
        <p class="text-sm text-gray-400 truncate">{{ $contact->email }}</p>
    </div>
    @if ($slot->isNotEmpty())
        <div class="ml-auto flex items-center gap-2 shrink-0">
            {{ $slot }}
        </div>
    @endif
</div>
