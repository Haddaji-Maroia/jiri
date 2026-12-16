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
                    title="Ajouter un projet"
                    :subtitle="$jiri ? 'Ajoutez un projet à l’épreuve et définissez sa pondération' : 'Créez un nouveau projet.'">

        @if ($jiri)
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Chercher un projet existant"
                   class="w-full border border-gray-800 rounded-lg px-4 py-3 mb-3">

            <div class="space-y-2 mb-6 max-h-8 overflow-y-auto">
                @forelse ($this->availableProjects as $project)
                    <div wire:key="available-project-{{ $project->id }}" class="flex items-center justify-between gap-3 border rounded-lg p-3">
                        <div class="min-w-0">
                            <p class="font-medium">{{ $project->name }}</p>
                            <p class="text-sm text-gray-400 truncate">{{ $project->description }}</p>
                        </div>
                        <button type="button" wire:click="attachProject('{{ $project->id }}')"
                                class="shrink-0 text-blue-800 border border-blue-800 rounded-lg px-3 py-1 text-sm hover:bg-blue-50 cursor-pointer">
                            Ajouter
                        </button>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Aucun projet disponible.</p>
                @endforelse
            </div>

            <p class="text-sm font-semibold mb-4 pt-4 border-t">Ou créer un nouveau projet</p>
        @endif


        <form wire:submit="createProject" class="space-y-5">
            <div>
                <label for="newName" class="block mb-2">Nom du projet</label>
                <input id="newName" type="text" wire:model="newName" placeholder="Ex. Portfolio"
                       class="w-full border border-gray-800 rounded-lg px-4 py-3">
                @error('newName') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="newDescription" class="block mb-2">Description</label>
                <textarea id="newDescription" wire:model="newDescription" rows="3"
                          placeholder="Courte description du projet..."
                          class="w-full border border-gray-800 rounded-lg px-4 py-3"></textarea>
            </div>

            <div>
                <label for="newRepoUrl" class="block mb-2">Cahier des charges</label>
                <input id="newRepoUrl" type="url" wire:model="newRepoUrl" placeholder="https://github.com/..."
                       class="w-full border border-gray-800 rounded-lg px-4 py-3">
                @error('newRepoUrl') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            @if ($jiri)
                <div>
                    <label for="weight" class="block mb-2">Pondération</label>
                    <input id="weight" type="number" step="0.05" min="0" max="1"
                           wire:model.live.debounce.300ms="weight" placeholder="0.20"
                           class="w-full border border-gray-800 rounded-lg px-4 py-3">
                    @error('weight') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-between text-sm">
                    <span>Total pondéré : {{ number_format($this->weightedTotal, 2) }}</span>
                    <span @class(['text-red-500' => $this->weightedTotal > 1])>
                        Évaluation globale : {{ number_format(1 - $this->weightedTotal, 2) }}
                    </span>
                </div>
            @endif

            <button type="submit" class="w-full bg-blue-800 text-white rounded-lg py-3 hover:bg-blue-900 cursor-pointer">
                Ajouter
            </button>
        </form>
    </x-modals.modal>
</div>
