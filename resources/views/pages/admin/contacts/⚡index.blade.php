<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.admin')]
class extends Component {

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
    <x-ui.page-header title="Contacts">
        <x-ui.buttons.primary-button>+ Ajouter un nouveau contact</x-ui.buttons.primary-button>
    </x-ui.page-header>

    <x-ui.search-input wire:model.live="search" placeholder="Chercher un contact" class="mb-8" />

    <x-ui.table>
        <x-slot:head>
            <x-ui.table.th>Nom</x-ui.table.th>
            <x-ui.table.th>Prénom</x-ui.table.th>
            <x-ui.table.th>Email</x-ui.table.th>
            <x-ui.table.th align="center">Actions</x-ui.table.th>
        </x-slot:head>

        @forelse ($this->contacts as $contact)
            <tr wire:key="{{ $contact->id }}" class="even:bg-gray-50">
                <x-ui.table.td>{{ $contact->lastname }}</x-ui.table.td>
                <x-ui.table.td>{{ $contact->firstname }}</x-ui.table.td>
                <x-ui.table.td>{{ $contact->email }}</x-ui.table.td>
                <x-ui.table.td><x-ui.table.table-actions /></x-ui.table.td>
            </tr>
        @empty
            <tr>
                <x-ui.table.td colspan="4" class="text-center text-gray-500">Aucun contact trouvé.</x-ui.table.td>
            </tr>
        @endforelse
    </x-ui.table>
</div>





