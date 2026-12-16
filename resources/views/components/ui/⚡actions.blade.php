<?php

use Livewire\Component;

new class extends Component
{
    public string $type;
    public string $itemId;

    public function edit(): void
    {
        $this->dispatch('edit-' . $this->type, id: $this->itemId);
    }

    public function delete(): void
    {
        $relation = match ($this->type) {
            'jiri' => 'jiris',
            'contact' => 'contacts',
            'project' => 'projects',
        };

        auth()->user()->$relation()->findOrFail($this->itemId)->delete();

        $this->dispatch($this->type . '-deleted');
    }
};
?>

<div class="flex justify-center gap-3">
    <button type="button" wire:click="edit" aria-label="Modifier" class="cursor-pointer hover:text-blue-800">
        <x-icons.pencil />
    </button>

    <button type="button" wire:click="delete"
            wire:confirm="Voulez-vous vraiment supprimer cet élément ?"
            aria-label="Supprimer" class="cursor-pointer hover:text-red-600">
        <x-icons.trash />
    </button>
</div>
