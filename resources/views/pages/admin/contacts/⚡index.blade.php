<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

new #[Layout('components.layouts.admin')]
class extends Component {


    public string $search = '';
    public string $sortField = 'lastname';
    public string $sortDirection = 'asc';


    #[Computed]
    public function contacts()
    {
        return auth()->user()->contacts()
            ->where(function ($query) {
                $query->where('firstname', 'like', '%' . $this->search . '%')
                    ->orWhere('lastname', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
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

    #[On('contact-added')]
    #[On('contact-deleted')]
    public function refreshContacts(): void
    {
    }

};
?>

<div>
    <x-ui.page-header :title="__('titles.contacts')">
        <x-ui.buttons.primary-button wire:click="$dispatch('open-add-contact')">
            {{ __('actions.add-contact') }}
        </x-ui.buttons.primary-button>
    </x-ui.page-header>

    <x-ui.search-input wire:model.live.debounce.300ms="search" :placeholder="__('messages.search-contact')" class="mb-8"/>

    <x-ui.table>
        <x-slot:head>
            <x-ui.table.th sortable :direction="$sortField === 'lastname' ? $sortDirection : null" wire:click="sortBy('lastname')">{{ __('table.lastname') }}</x-ui.table.th>
            <x-ui.table.th sortable :direction="$sortField === 'firstname' ? $sortDirection : null" wire:click="sortBy('firstname')">{{ __('table.firstname') }}</x-ui.table.th>
            <x-ui.table.th sortable :direction="$sortField === 'email' ? $sortDirection : null" wire:click="sortBy('email')">{{ __('table.email') }}</x-ui.table.th>
            <x-ui.table.th align="center">{{ __('table.actions') }}</x-ui.table.th>
        </x-slot:head>

        @forelse ($this->contacts as $contact)
            <tr wire:key="{{ $contact->id }}" class="even:bg-gray-50">
                <x-ui.table.td>{{ $contact->lastname }}</x-ui.table.td>
                <x-ui.table.td>{{ $contact->firstname }}</x-ui.table.td>
                <x-ui.table.td>{{ $contact->email }}</x-ui.table.td>
                <x-ui.table.td>
                    <livewire:ui.actions type="contact" :item-id="$contact->id" :key="'actions-' . $contact->id" />
                </x-ui.table.td>
            </tr>
        @empty
            <tr>
                <x-ui.table.td colspan="4" class="text-center text-gray-500">{{ __('messages.no-contact') }}</x-ui.table.td>
            </tr>
        @endforelse
    </x-ui.table>

    <livewire:modals.add-contact/>
</div>
