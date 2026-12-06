<div {{ $attributes->only('class')->merge(['class' => 'relative']) }}>
    <svg class="w-4 h-4 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2"
         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="11" cy="11" r="7"/>
        <path d="m20 20-3.5-3.5"/>
    </svg>
    <input type="search"
           {{ $attributes->except('class') }}
           class="bg-white rounded-lg pl-10 pr-4 py-3 w-72 text-sm">
</div>
