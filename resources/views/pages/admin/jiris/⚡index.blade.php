<?php

use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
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
            ->get();
    }

    #[On('jiri-updated')]
    #[On('jiri-deleted')]
    public function refreshJiris(): void
    {
    }
};
?>

@php
    $statusLabels = [
        'upcoming' => 'À venir',
        'ongoing' => 'En cours',
        'finished' => 'Terminée',
        'archived' => 'Archivée',
    ];
@endphp

<div>
    <x-ui.page-header title="Épreuves">
        <a href="{{ route('jiri.create') }}" class="btn-main">+ Ajouter une épreuve</a>
    </x-ui.page-header>

    <x-ui.search-input wire:model.live.debounce.300ms="search" placeholder="Chercher une épreuve" class="mb-8" />

    <x-ui.table>
        <x-slot:head>
            <x-ui.table.th>Nom</x-ui.table.th>
            <x-ui.table.th>Date</x-ui.table.th>
            <x-ui.table.th>Horaires</x-ui.table.th>
            <x-ui.table.th align="center">Étudiants</x-ui.table.th>
            <x-ui.table.th align="center">Jury</x-ui.table.th>
            <x-ui.table.th align="center">Statut</x-ui.table.th>
            <x-ui.table.th align="center">Actions</x-ui.table.th>
        </x-slot:head>

        @forelse ($this->jiris as $jiri)
            <tr wire:key="{{ $jiri->id }}" class="relative even:bg-gray-50 hover:bg-blue-50">

                <x-ui.table.td>
                    <a href="{{ route('jiri.show', $jiri) }}" class="font-medium text-blue-800 hover:underline after:absolute after:inset-0">{{ $jiri->name }}</a>
                </x-ui.table.td>
                <x-ui.table.td>{{ Carbon::parse($jiri->date)->format('d/m/Y') }}</x-ui.table.td>
                <x-ui.table.td>{{ substr($jiri->begins_at, 0, 5) }} – {{ substr($jiri->ends_at, 0, 5) }}</x-ui.table.td>
                <x-ui.table.td class="text-center">{{ $jiri->evaluated_count }}</x-ui.table.td>
                <x-ui.table.td class="text-center">{{ $jiri->evaluators_count }}</x-ui.table.td>
                <x-ui.table.td class="text-center">
                    <span class="text-sm px-3 py-1 rounded-lg border border-blue-800 text-blue-800">
                        {{ $statusLabels[$jiri->status] ?? $jiri->status }}
                    </span>
                </x-ui.table.td>

                <x-ui.table.td>
                    <div class="relative z-10">
                        <livewire:ui.actions type="jiri" :item-id="$jiri->id" :key="'actions-' . $jiri->id" />
                    </div>
                </x-ui.table.td>
            </tr>
        @empty
            <tr>
                <x-ui.table.td colspan="7" class="text-center text-gray-500">Aucune épreuve trouvée.</x-ui.table.td>

            </tr>
        @endforelse
    </x-ui.table>

    <livewire:jiri.edit-jiri />
</div>
