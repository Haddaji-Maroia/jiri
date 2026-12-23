<?php

use App\Models\Jiri;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public ?Jiri $jiri = null;

    public bool $open = false;
    public string $search = '';

    public string $newName = '';
    public string $newDescription = '';
    public string $newRepoUrl = '';
    public string $weight = '';

    #[On('open-add-project')]
    public function openModal(): void
    {
        $this->reset(['search', 'newName', 'newDescription', 'newRepoUrl', 'weight']);
        $this->resetValidation();
        $this->open = true;
    }

    #[Computed]
    public function availableProjects()
    {
        if (! $this->jiri) {
            return collect();
        }

        return auth()->user()->projects()
            ->whereDoesntHave('jiris', function ($query) {
                $query->where('jiris.id', $this->jiri->id);
            })
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->limit(5)
            ->get();
    }

    #[Computed]
    public function weightedTotal(): float
    {
        if (! $this->jiri) {
            return 0;
        }

        return $this->jiri->projects()->sum('percentage') / 100 + (float) $this->weight;
    }

    public function attachProject(string $projectId): void
    {
        $this->validate(['weight' => 'required|numeric|min:0|max:1']);

        $this->jiri->projects()->attach($projectId, [
            'percentage' => (int) round($this->weight * 100),
        ]);

        $this->dispatch('project-added');
        $this->open = false;
    }

    public function createProject(): void
    {
        $this->validate([
            'newName' => 'required|min:2',
            'newRepoUrl' => 'nullable|url',
        ]);

        if ($this->jiri) {
            $this->validate(['weight' => 'required|numeric|min:0|max:1']);
        }

        $project = auth()->user()->projects()->create([
            'name' => $this->newName,
            'description' => $this->newDescription,
            'repo_url' => $this->newRepoUrl ?: null,
        ]);

        if ($this->jiri) {
            $this->attachProject($project->id);
        } else {
            $this->dispatch('project-added');
            $this->open = false;
        }
    }
};
?>

<div>
    <x-modals.modal :show="$open" close="$set('open', false)"
                    :title="__('titles.add-project')"
                    :subtitle="__('messages.add-project-jiri-subtitle')">

        <div x-data="{
                active: 'existing',
                toggle(section) {
                    this.active = this.active === section ? null : section
                }
            }">

            <button type="button" @click="toggle('existing')"
                    class="w-full flex justify-between items-center text-sm font-semibold py-3 cursor-pointer">
                {{ __('messages.choose-existing-project') }}
                <span x-text="active === 'existing' ? '−' : '+'"></span>
            </button>

            <div x-show="active === 'existing'" x-collapse.duration.500ms>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('messages.search-existing-project') }}"
                       class="w-full border border-gray-800 rounded-lg px-4 py-3 mb-3">

                <div class="space-y-2 mb-4 max-h-34 overflow-y-auto">
                    @forelse ($this->availableProjects as $project)
                        <div wire:key="available-project-{{ $project->id }}" class="flex items-center justify-between gap-3 border rounded-lg p-3">
                            <div class="min-w-0">
                                <p class="font-medium">{{ $project->name }}</p>
                                <p class="text-sm text-gray-400 truncate">{{ $project->description }}</p>
                            </div>
                            <button type="button" wire:click="attachProject('{{ $project->id }}')"
                                    class="shrink-0 text-blue-800 border border-blue-800 rounded-lg px-3 py-1 text-sm hover:bg-blue-50 cursor-pointer">
                                {{ __('actions.add') }}
                            </button>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">{{ __('messages.no-project-available') }}</p>
                    @endforelse
                </div>
            </div>


            <button type="button" @click="toggle('create')"
                    class="w-full flex justify-between items-center text-sm font-semibold py-3 border-t cursor-pointer">
                {{ __('messages.or-create-project') }}
                <span x-text="active === 'create' ? '−' : '+'"></span>
            </button>

            <div x-show="active === 'create'" x-collapse.duration.500ms>
                <form wire:submit="createProject" class="space-y-5 pb-4">
                    <div>
                        <label for="newName" class="block mb-2">{{ __('forms.project-name') }}</label>
                        <input id="newName" type="text" wire:model="newName" placeholder="{{ __('forms.project-name-placeholder') }}"
                               class="w-full border border-gray-800 rounded-lg px-4 py-3">
                        @error('newName') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="newDescription" class="block mb-2">{{ __('table.description') }}</label>
                        <textarea id="newDescription" wire:model="newDescription" rows="3"
                                  placeholder="{{ __('forms.project-description-placeholder') }}"
                                  class="w-full border border-gray-800 rounded-lg px-4 py-3"></textarea>
                    </div>

                    <div>
                        <label for="newRepoUrl" class="block mb-2">{{ __('forms.specifications') }}</label>
                        <input id="newRepoUrl" type="url" wire:model="newRepoUrl" placeholder="https://github.com/..."
                               class="w-full border border-gray-800 rounded-lg px-4 py-3">
                        @error('newRepoUrl') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full bg-blue-800 text-white rounded-lg py-3 hover:bg-blue-900 cursor-pointer">
                        {{ __('actions.add') }}
                    </button>
                </form>
            </div>
        </div>


        <div class="border-t pt-4">
            <label for="weight" class="block mb-2">{{ __('forms.weight') }}</label>
            <input id="weight" type="number" step="0.05" min="0" max="1"
                   wire:model.live.debounce.300ms="weight" placeholder="0.20"
                   class="w-full border border-gray-800 rounded-lg px-4 py-3">
            @error('weight') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror

            <div class="flex justify-between text-sm mt-2">
                <span>{{ __('messages.weighted-total', ['total' => number_format($this->weightedTotal, 2)]) }}</span>
                <span @class(['text-red-500' => $this->weightedTotal > 1])>
                    {{ __('messages.global-evaluation', ['total' => number_format(1 - $this->weightedTotal, 2)]) }}
                </span>
            </div>
        </div>
    </x-modals.modal>
</div>
