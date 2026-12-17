<?php

use App\Livewire\Forms\JiriForm;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public JiriForm $form;
    public bool $open = false;

    #[On('edit-jiri')]
    public function openModal(string $id): void
    {
        $jiri = auth()->user()->jiris()->findOrFail($id);

        $this->form->setJiri($jiri);
        $this->resetValidation();
        $this->open = true;
    }

    public function save(): void
    {
        $this->form->update();

        $this->dispatch('jiri-updated');
        $this->open = false;
    }
};
?>

<div>
    <x-modals.modal :show="$open" close="$set('open', false)"
                    :title="__('titles.edit-jiri')" :subtitle="__('messages.edit-jiri-subtitle')">
        <form wire:submit="save">
            <x-forms.label-and-input type="text" model="form.name" name="form.name">{{ __('forms.jiri-name') }}</x-forms.label-and-input>
            <x-forms.label-and-input type="date" model="form.date" name="form.date">{{ __('forms.date') }}</x-forms.label-and-input>
            <x-forms.label-and-input type="time" model="form.begins_at" name="form.begins_at">{{ __('forms.begins-at') }}</x-forms.label-and-input>
            <x-forms.label-and-input type="time" model="form.ends_at" name="form.ends_at">{{ __('forms.ends-at') }}</x-forms.label-and-input>

            <button type="submit" class="w-full bg-blue-800 text-white rounded-lg py-3 mt-4 hover:bg-blue-900 cursor-pointer">
                {{ __('actions.save') }}
            </button>
        </form>
    </x-modals.modal>
</div>
