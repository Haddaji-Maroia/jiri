@props([
    'name',
    'type',
    'placeholder' => null,
    'model' => '',
])

<label for="{{ $name }}" {{ $attributes->class(['block mb-2']) }}>
    {{ $slot }}
</label>
<input class="w-full border rounded-lg px-4 py-2 mb-2"
       id="{{ $name }}"
       @if($model) wire:model="{{ $model }}" @endif
       type="{{ $type }}"
       name="{{ $name }}"
       placeholder="{{ $placeholder }}"
>
@error($name)
    <p class="text-red-500 mb-3" >{{ $message }}</p>
@enderror

