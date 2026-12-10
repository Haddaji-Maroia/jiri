<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.admin')] class extends Component {

    public string $search = '';

    #[Computed]
    public function jiris()
    {
        return auth()->user()->jiris()
            ->withCount(['evaluated', 'evaluators'])
            ->where('name', 'like', '%' . $this->search . '%')
            ->orderBy('date')
            ->get();
    }
};
?>

<div>
    <x-ui.page-header title="Épreuves">
        <x-ui.buttons.primary-button x-data x-on:click="$dispatch('open-add-epreuve')">
            + Ajouter une épreuve
        </x-ui.buttons.primary-button>
    </x-ui.page-header>

    <x-ui.search-input wire:model.live="search" placeholder="Chercher une épreuve" />

    <div class="flex flex-col gap-4 mt-8">
        @forelse ($this->jiris as $jiri)
            <a href="{{ route('jiri.show', $jiri) }}" wire:key="{{ $jiri->id }}" class="block">
                <x-jiri.card
                    :title="$jiri->name"
                    :students="$jiri->evaluated_count"
                    :jury="$jiri->evaluators_count"
                    status="À venir"
                />
            </a>
        @empty
            <p class="text-gray-500">Aucune épreuve trouvée.</p>
        @endforelse
    </div>

</div>
