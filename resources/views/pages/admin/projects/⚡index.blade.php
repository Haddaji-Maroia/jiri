<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.admin')]
class extends Component {

    public string $search = '';

    #[Computed]
    public function projects()
    {
        return auth()->user()->projects()
            ->withCount('jiris')
            ->where('name', 'like', '%' . $this->search . '%')
            ->orderBy('name')
            ->get();
    }

};
?>

<div>
    <x-ui.page-header title="Projets">
        <x-ui.buttons.primary-button>+ Ajouter un nouveau projet</x-ui.buttons.primary-button>
    </x-ui.page-header>

    <x-ui.search-input wire:model.live="search" placeholder="Chercher un projet" class="mb-8" />

    <x-ui.table>
        <x-slot:head>
            <x-ui.table.th>Nom</x-ui.table.th>
            <x-ui.table.th>Description</x-ui.table.th>
            <x-ui.table.th align="center">Lien</x-ui.table.th>
            <x-ui.table.th align="center">Actions</x-ui.table.th>
        </x-slot:head>

        @forelse ($this->projects as $project)
            <tr wire:key="{{ $project->id }}" class="even:bg-gray-50">
                <x-ui.table.td>{{ $project->name }}</x-ui.table.td>

                <x-ui.table.td>
                    <p class="truncate max-w-48">{{ $project->description }}</p>
                </x-ui.table.td>

                <x-ui.table.td class="text-center">
                    @if ($project->repo_url)
                        <a href="{{ $project->repo_url }}" target="_blank"
                           class="text-blue-800 underline">GitHub</a>
                    @else
                        <span class="text-gray-400">—</span>
                    @endif
                </x-ui.table.td>

                <x-ui.table.td>
                    <x-ui.table.table-actions/>
                </x-ui.table.td>
            </tr>
        @empty
            <tr>
                <x-ui.table.td colspan="4" class="text-center text-gray-500">
                    Aucun projet trouvé.
                </x-ui.table.td>
            </tr>
        @endforelse
    </x-ui.table>
</div>
