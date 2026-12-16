<?php

use App\Models\Jiri;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

new #[Layout('components.layouts.admin')]
class extends Component {

    public Jiri $jiri;

    public string $studentSearch = '';
    public string $evaluatorSearch = '';
    public string $projectSearch = '';

    #[Computed]
    public function students()
    {
        return $this->jiri->evaluated()
            ->when($this->studentSearch, function ($query) {
                $query->where(function ($query) {
                    $query->where('firstname', 'like', '%' . $this->studentSearch . '%')
                        ->orWhere('lastname', 'like', '%' . $this->studentSearch . '%');
                });
            })
            ->orderBy('lastname')
            ->get();
    }

    #[Computed]
    public function evaluators()
    {
        return $this->jiri->evaluators()
            ->when($this->evaluatorSearch, function ($query) {
                $query->where(function ($query) {
                    $query->where('firstname', 'like', '%' . $this->evaluatorSearch . '%')
                        ->orWhere('lastname', 'like', '%' . $this->evaluatorSearch . '%');
                });
            })
            ->orderBy('lastname')
            ->get();
    }

    #[Computed]
    public function projects()
    {
        return $this->jiri->projects()
            ->when($this->projectSearch, function ($query) {
                $query->where('name', 'like', '%' . $this->projectSearch . '%');
            })
            ->orderBy('name')
            ->get();
    }

    #[On('contact-added')]
    #[On('project-added')]
    public function refreshLists(): void
    {
    }

    #[On('jiri-updated')]
    public function refreshJiri(): void
    {
        $this->jiri->refresh();
    }
};
?>

<div>
    <div class="mb-10 flex flex-col gap-4 md:flex-row md:justify-between md:items-start">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <h1 class="text-2xl font-semibold">{{ $jiri->name }}</h1>
                <x-jiri.status-badge :status="$jiri->status" />
            </div>

            <div class="flex flex-wrap gap-6 text-gray-500">
                <span>{{ Carbon::parse($jiri->date)->format('d/m/Y') }}</span>
                <span>{{ substr($jiri->begins_at, 0, 5) }} – {{ substr($jiri->ends_at, 0, 5) }}</span>
            </div>
        </div>

        <button type="button" wire:click="$dispatch('edit-jiri', { id: '{{ $jiri->id }}' })" class="btn-sec">
            Modifier l'épreuve
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12">

        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold">Étudiants</h2>
                <p class="text-sm text-gray-500">{{ $this->students->count() }} étudiant(s)</p>
            </div>

            <div class="flex items-center gap-3 mb-4">
                <x-ui.search-input wire:model.live.debounce.300ms="studentSearch" placeholder="Chercher un étudiant" class="flex-1" />
                <x-ui.buttons.add-button wire:click="$dispatch('open-add-contact', { role: 'evaluated' })">Ajouter un étudiant</x-ui.buttons.add-button>
            </div>

            <div class="space-y-3">
                @forelse ($this->students as $student)
                    <x-jiri.person-card :contact="$student" wire:key="student-{{ $student->id }}" />
                @empty
                    <p class="text-gray-500">Aucun étudiant trouvé.</p>
                @endforelse
            </div>
        </section>

        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold">Membres jury</h2>
                <p class="text-sm text-gray-500">{{ $this->evaluators->count() }} membre(s)</p>
            </div>

            <div class="flex items-center gap-3 mb-4">
                <x-ui.search-input wire:model.live.debounce.300ms="evaluatorSearch" placeholder="Chercher un membre" class="flex-1" />
                <x-ui.buttons.add-button wire:click="$dispatch('open-add-contact', { role: 'evaluator' })">Ajouter un membre</x-ui.buttons.add-button>
            </div>

            <div class="space-y-3">
                @forelse ($this->evaluators as $evaluator)
                    <x-jiri.person-card :contact="$evaluator" color="bg-gray-200" wire:key="evaluator-{{ $evaluator->id }}" />
                @empty
                    <p class="text-gray-500">Aucun membre trouvé.</p>
                @endforelse
            </div>
        </section>

    </div>

    <section>
        <div class="mb-4">
            <h2 class="text-lg font-semibold">Projets</h2>
            <p class="text-sm text-gray-500">{{ $this->projects->count() }} projet(s)</p>
        </div>

        <div class="flex items-center gap-3 mb-4">
            <x-ui.search-input wire:model.live.debounce.300ms="projectSearch" placeholder="Chercher un projet" class="flex-1 md:flex-none" />
            <x-ui.buttons.add-button wire:click="$dispatch('open-add-project')">Ajouter un projet</x-ui.buttons.add-button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($this->projects as $project)
                <x-jiri.project-card :project="$project" wire:key="project-{{ $project->id }}" />
            @empty
                <p class="text-gray-500 col-span-full">Aucun projet trouvé.</p>
            @endforelse
        </div>
    </section>

    <livewire:modals.edit-jiri />
    <livewire:modals.add-contact :jiri="$jiri" />
    <livewire:modals.add-project :jiri="$jiri" />
</div>
