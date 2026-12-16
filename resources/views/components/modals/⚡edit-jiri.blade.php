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
                    title="Modifier l'épreuve" subtitle="Modifiez les informations de l'épreuve.">
        <form wire:submit="save">
            <x-forms.label-and-input type="text" model="form.name" name="form.name">Nom de l'épreuve</x-forms.label-and-input>
            <x-forms.label-and-input type="date" model="form.date" name="form.date">Date</x-forms.label-and-input>
            <x-forms.label-and-input type="time" model="form.begins_at" name="form.begins_at">Heure de début</x-forms.label-and-input>
            <x-forms.label-and-input type="time" model="form.ends_at" name="form.ends_at">Heure de fin</x-forms.label-and-input>

            <button type="submit" class="w-full bg-blue-800 text-white rounded-lg py-3 mt-4 hover:bg-blue-900 cursor-pointer">
                Enregistrer les modifications
            </button>
        </form>
    </x-modals.modal>
</div>
