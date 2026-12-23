<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public string $type;
    public string $itemId;

    protected function relation(): string
    {
        return match ($this->type) {
            'jiri' => 'jiris',
            'contact' => 'contacts',
            'project' => 'projects',
        };
    }

    #[Computed]
    public function confirmMessage(): string
    {
        if ($this->type === 'jiri') {
            return __('messages.confirm-delete');
        }

        $relation = $this->relation();
        $item = auth()->user()->$relation()->with('jiris')->findOrFail($this->itemId);

        if ($item->jiris->isEmpty()) {
            return __('messages.confirm-delete');
        }

        return __('messages.confirm-delete-used', [
            'jiris' => $item->jiris->pluck('name')->join(', '),
        ]);
    }

    public function edit(): void
    {
        $this->dispatch('edit-' . $this->type, id: $this->itemId);
    }

    public function delete(): void
    {
        $relation = $this->relation();

        auth()->user()->$relation()->findOrFail($this->itemId)->delete();

        $this->dispatch($this->type . '-deleted');
    }
};
?>

<div class="flex justify-center gap-3">
    <button type="button" wire:click="edit" aria-label="{{ __('actions.edit') }}" class="cursor-pointer hover:text-blue-800">
        <x-icons.pencil />
    </button>

    <button type="button" wire:click="delete"
            wire:confirm="{{ $this->confirmMessage }}"
            aria-label="{{ __('actions.delete') }}">
        <x-icons.trash />
    </button>
</div>
