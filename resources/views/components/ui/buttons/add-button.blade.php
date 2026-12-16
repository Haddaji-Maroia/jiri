<button type="button"
    {{ $attributes->merge(['class' => 'bg-blue-800 text-white rounded-lg px-6 py-3 shrink-0 hover:bg-blue-900 cursor-pointer']) }}>
    {{ $slot }}
</button>
