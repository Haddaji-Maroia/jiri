@props(['title', 'subtitle' => null, 'show' => false, 'close'])

@if ($show)
    <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 w-full max-w-md max-h-screen">

            <div class="flex justify-between items-start mb-1">
                <h2 class="font-semibold text-lg">{{ $title }}</h2>
                <button type="button" wire:click="{{ $close }}" class="cursor-pointer" aria-label="{{ __('actions.close') }}">✕</button>
            </div>

            @if ($subtitle)
                <p class="text-sm text-gray-600 mb-6">{{ $subtitle }}</p>
            @endif

            {{ $slot }}
        </div>
    </div>
@endif
