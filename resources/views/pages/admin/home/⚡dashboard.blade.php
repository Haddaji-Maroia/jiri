<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.admin')]
class extends Component {

    public string $search = '';

    #[Computed]
    public function jiris()
    {
        return auth()->user()->jiris()
            ->withCount(['evaluated', 'evaluators'])
            ->where('name', 'like', '%' . $this->search . '%')
            ->orderBy('date')
            ->get()
            ->groupBy('status');
    }
};
?>

<div>
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-8">
        <x-ui.search-input wire:model.live.debounce.300ms="search" :placeholder="__('messages.search-jiri')" class="sm:w-72" />
        <a href="{{ route('jiri.create') }}" class="btn-main">{{ __('actions.add-jiri') }}</a>
    </div>

    @foreach (['ongoing', 'upcoming', 'finished', 'archived'] as $status)
        @if ($this->jiris->has($status))
            <section class="mb-10">
                <h2 class="text-lg font-semibold mb-4">
                    {{ __('titles.jiris-' . $status) }}
                    <span class="text-gray-400 font-normal">({{ $this->jiris[$status]->count() }})</span>
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    @foreach ($this->jiris[$status] as $jiri)
                        <x-jiri.card :jiri="$jiri" wire:key="jiri-{{ $jiri->id }}" />
                    @endforeach
                </div>
            </section>
        @endif
    @endforeach

    @if ($this->jiris->isEmpty())
        <p class="text-gray-500">{{ __('messages.no-jiri') }}</p>
    @endif
</div>
