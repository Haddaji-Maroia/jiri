@props(['align' => 'left'])

<th @class([
    'font-semibold px-6 py-4',
    'text-left' => $align === 'left',
    'text-center' => $align === 'center',
    'sortable'
])>
    {{ $slot }}
</th>
