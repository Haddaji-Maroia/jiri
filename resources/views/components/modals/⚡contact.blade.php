<?php

use App\Livewire\Forms\ContactForm;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public ContactForm $form;
    public bool $open = false;

    #[On('create-contact')]
    public function create(): void
    {
        $this->form->reset();

        $this->resetValidation();

        $this->open = true;
    }

    #[On('edit-contact')]
    public function edit(string $id): void
    {
        $contact = auth()->user()->contacts()->findOrFail($id);

        $this->form->setContact($contact);
        $this->resetValidation();
        $this->open = true;
    }

    public function save(): void
    {
        if ($this->form->contact) {
            $this->form->update();
        } else {
            $this->form->store();
        }

        $this->dispatch('contact-saved');
        $this->open = false;
    }
};
?>

<div>
    <x-modals.modal :show="$open" close="$set('open', false)"
                    :title="$form->contact ? __('titles.edit-contact') : __('titles.new-contact')">

        <form wire:submit="save" class="space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <input type="text" wire:model="form.firstname" placeholder="{{ __('table.firstname') }}" class="w-full border rounded-lg px-4 py-2">
                    @error('form.firstname') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="text" wire:model="form.lastname" placeholder="{{ __('table.lastname') }}" class="w-full border rounded-lg px-4 py-2">
                    @error('form.lastname') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <input type="email" wire:model="form.email" placeholder="{{ __('table.email') }}" class="w-full border rounded-lg px-4 py-2">
                @error('form.email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full bg-blue-800 text-white rounded-lg py-3 hover:bg-blue-900 cursor-pointer">
                {{ $form->contact ? __('actions.save') : __('actions.add') }}
            </button>
        </form>
    </x-modals.modal>
</div>
