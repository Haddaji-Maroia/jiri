<?php

use App\Models\Jiri;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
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
    <div class="mb-10 flex flex-col gap-4 md:flex-row md:justify-between md:items-start">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <h1 class="text-2xl font-semibold">{{ $jiri->name }}</h1>
                <span class="text-sm px-3 py-1 rounded-lg border border-blue-800 text-blue-800">
                    {{ $statusLabels[$jiri->status] ?? $jiri->status }}
                </span>
            </div>

            <div class="flex flex-wrap gap-6 text-gray-500">
                <span>{{ Carbon::parse($jiri->date)->format('d/m/Y') }}</span>
                <span>{{ substr($jiri->begins_at, 0, 5) }} – {{ substr($jiri->ends_at, 0, 5) }}</span>
            </div>
        </div>

        <a href="#"
           class="shrink-0 border border-blue-800 text-blue-800 rounded-lg px-6 py-2 hover:bg-blue-50">
            Modifier l'épreuve
        </a>
    </div>


    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-12">

        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold">Étudiants</h2>
                <p class="text-sm text-gray-500">{{ $this->students->count() }} étudiant(s)</p>
            </div>

            <div class="flex items-center gap-3 mb-4">
                <x-ui.search-input wire:model.live="studentSearch" placeholder="Chercher un étudiant" class="flex-1" />
                <x-ui.buttons.add-button>Ajouter un étudiant</x-ui.buttons.add-button>
            </div>

            <div class="space-y-3">
                @forelse ($this->students as $student)
                    <div wire:key="student-{{ $student->id }}" class="bg-white rounded-lg p-3 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-blue-50 text-blue-800 flex items-center justify-center">
                            <span class="text-xs font-semibold">
                                {{ substr($student->firstname, 0, 1) }}{{ substr($student->lastname, 0, 1) }}
                            </span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-medium">{{ $student->lastname }} {{ $student->firstname }}</h3>
                            <p class="text-sm text-gray-400 truncate">{{ $student->email }}</p>
                        </div>
                    </div>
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
                <x-ui.search-input wire:model.live="evaluatorSearch" placeholder="Chercher un membre" class="flex-1" />
                <x-ui.buttons.add-button>Ajouter un membre</x-ui.buttons.add-button>
            </div>

            <div class="space-y-3">
                @forelse ($this->evaluators as $evaluator)
                    <div wire:key="evaluator-{{ $evaluator->id }}" class="bg-white rounded-lg p-3 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center">
                            <span class="text-xs font-semibold">
                                {{ substr($evaluator->firstname, 0, 1) }}{{ substr($evaluator->lastname, 0, 1) }}
                            </span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-medium">{{ $evaluator->lastname }} {{ $evaluator->firstname }}</h3>
                            <p class="text-sm text-gray-400 truncate">{{ $evaluator->email }}</p>
                        </div>
                    </div>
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
            <x-ui.search-input wire:model.live="projectSearch" placeholder="Chercher un projet" class="flex-1 md:flex-none" />
            <x-ui.buttons.add-button>Ajouter un projet</x-ui.buttons.add-button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse ($this->projects as $project)
                <div wire:key="project-{{ $project->id }}" class="bg-white rounded-xl p-5">
                    <div class="flex justify-between items-start gap-3 mb-2">
                        <h3 class="font-semibold">{{ $project->name }}</h3>
                        <span class="text-sm bg-blue-50 text-blue-800 px-2 py-0.5 rounded">
                            {{ $project->pivot->percentage }}%
                        </span>
                    </div>
                    <p class="text-gray-600 text-sm line-clamp-2">{{ $project->description }}</p>
                </div>
            @empty
                <p class="text-gray-500 col-span-full">Aucun projet trouvé.</p>
            @endforelse
        </div>
    </section>
</div>
