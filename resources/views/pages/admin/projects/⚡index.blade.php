<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

new #[Layout('components.layouts.admin')]
class extends Component {

    public string $search = '';
    public string $sortField = 'name';
    public string $sortDirection = 'asc';

    #[Computed]
    public function projects()
    {
        return auth()->user()->projects()
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->get();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    #[On('project-added')]
    #[On('project-deleted')]
    public function refreshProjects(): void
    {
    }

};
?>

<div>
    <x-ui.page-header :title="__('titles.projects')">
        <x-ui.buttons.primary-button wire:click="$dispatch('open-add-project')">
            {{ __('actions.add-project') }}
        </x-ui.buttons.primary-button>
    </x-ui.page-header>

    <x-ui.search-input wire:model.live.debounce.300ms="search" :placeholder="__('messages.search-project')" class="mb-8" />

    <x-ui.table>
        <x-slot:head>
            <x-ui.table.th sortable :direction="$sortField === 'name' ? $sortDirection : null" wire:click="sortBy('name')">{{ __('table.name') }}</x-ui.table.th>
            <x-ui.table.th sortable :direction="$sortField === 'description' ? $sortDirection : null" wire:click="sortBy('description')">{{ __('table.description') }}</x-ui.table.th>
            <x-ui.table.th align="center">{{ __('table.link') }}</x-ui.table.th>
            <x-ui.table.th align="center">{{ __('table.actions') }}</x-ui.table.th>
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
                    <livewire:ui.actions type="project" :item-id="$project->id" :key="'actions-' . $project->id" />
                </x-ui.table.td>
            </tr>
        @empty
            <tr>
                <x-ui.table.td colspan="4" class="text-center text-gray-500">
                    {{ __('messages.no-project') }}
                </x-ui.table.td>
            </tr>
        @endforelse
    </x-ui.table>

    <livewire:modals.add-project />
</div>
