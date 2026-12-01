<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {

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

    <div class="flex justify-between items-center mb-8">
        <div class="relative">
            <input type="search"
                   wire:model.live="search"
                   placeholder="Chercher un projet"
                   class="bg-white rounded-lg pl-4 pr-4 py-3 w-72 text-sm">
        </div>

        <button type="button"
                class="bg-blue-800 text-white rounded-lg px-14 py-3 hover:bg-blue-900 cursor-pointer">
            + Ajouter un nouveau projet
        </button>
    </div>

    <div class="bg-white rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
            <tr class="border-b border-gray-300">
                <th class="text-left font-semibold px-6 py-4">Nom</th>
                <th class="text-left font-semibold px-6 py-4">Description</th>
                <th class="text-center font-semibold px-6 py-4">Lien</th>
                <th class="text-center font-semibold px-6 py-4">Actions</th>
            </tr>
            </thead>

            <tbody>
            @forelse ($this->projects as $project)
                <tr wire:key="{{ $project->id }}" class="even:bg-gray-50">
                    <td class="px-6 py-3">{{ $project->name }}</td>

                    <td class="px-6 py-3">
                        <p class="truncate max-w-48">{{ $project->description }}</p>
                    </td>

                    <td class="px-6 py-3 text-center">
                        @if ($project->repo_url)
                            <a href="{{ $project->repo_url }}" target="_blank"
                               class="text-blue-800 underline">GitHub</a>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>

                    <td class="px-6 py-3">
                        <div class="flex justify-center gap-3">
                            <button type="button" aria-label="Edit" class="cursor-pointer hover:text-blue-800">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                                </svg>
                            </button>
                            <button type="button" aria-label="Delete" class="cursor-pointer hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                        Aucun projet trouvé.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
