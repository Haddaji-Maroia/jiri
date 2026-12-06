@props(['title'])

<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-semibold">{{ $title }}</h1>

    {{ $slot }}
</div>
