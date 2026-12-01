<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {

    public string $search = '';

    #[Computed]
    public function contacts()
    {
        return auth()->user()->contacts()
            ->withCount('jiris')
            ->where(function ($query) {
                $query->where('firstname', 'like', '%' . $this->search . '%')
                    ->orWhere('lastname', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->orderBy('lastname')
            ->get();
    }
};
?>

<div>
    <div class="flex justify-between items-center mb-8">
        <x-ui.search-input wire:model.live="search" placeholder="Chercher un contact" />

        <x-ui.primary-button>+ Ajouter un nouveau contact</x-ui.primary-button>
    </div>

    <div class="bg-white rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
            <tr class="border-b border-gray-300">
                <th class="text-left font-semibold px-6 py-4">Nom</th>
                <th class="text-left font-semibold px-6 py-4">Prénom</th>
                <th class="text-left font-semibold px-6 py-4">Email</th>
                <th class="text-center font-semibold px-6 py-4">Actions</th>
            </tr>
            </thead>

            <tbody>
            @foreach ($this->contacts as $contact)
                <tr wire:key="{{ $contact->id }}" class="even:bg-gray-50">
                    <td class="px-6 py-3">{{ $contact->lastname }}</td>
                    <td class="px-6 py-3">{{ $contact->firstname }}</td>
                    <td class="px-6 py-3">{{ $contact->email }}</td>
                    <td class="px-6 py-3">
                        <x-ui.table-actions/>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>





