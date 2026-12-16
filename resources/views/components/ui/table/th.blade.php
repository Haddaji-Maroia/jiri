@props([
    'align' => 'left',
    'sortable' => false,
    'direction' => null,
])

<th {{ $attributes->class([
    'font-semibold px-6 py-4',
    'text-left' => $align === 'left',
    'text-center' => $align === 'center',
    'cursor-pointer select-none hover:text-blue-800' => $sortable,
]) }}>
    {{ $slot }}

    @if ($sortable)
        <span class="ml-1 text-xs">
            @if ($direction === 'asc')
                ▲
            @elseif ($direction === 'desc')
                ▼
            @else
                <span class="text-gray-300">▲▼</span>
            @endif
        </span>
    @endif
</th>
