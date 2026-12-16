<?php

use App\Livewire\Forms\JiriForm;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.admin')]
class extends Component {
    public JiriForm $form;

    public function save()
    {
        $jiri = $this->form->store();

        return $this->redirect(route('jiri.show', $jiri));
    }
};
?>

<div class="max-w-xl mx-auto">

    <div class="bg-white rounded-2xl p-8">
        <h1 class="text-2xl font-semibold mb-1">Nouvelle épreuve</h1>
        <p class="text-gray-500 mb-8">Créez une nouvelle épreuve pour organiser votre jury.</p>

        <form wire:submit="save" class="space-y-2">

            <x-forms.label-and-input type="text" model="form.name" name="form.name" placeholder="Ex. Projets Web S3">
                Nom de l'épreuve
            </x-forms.label-and-input>

            <x-forms.label-and-input type="date" model="form.date" name="form.date">
                Date
            </x-forms.label-and-input>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-forms.label-and-input type="time" model="form.begins_at" name="form.begins_at">
                        Heure de début
                    </x-forms.label-and-input>
                </div>
                <div>
                    <x-forms.label-and-input type="time" model="form.ends_at" name="form.ends_at">
                        Heure de fin
                    </x-forms.label-and-input>
                </div>
            </div>

            <p class="text-sm text-gray-400 pt-2">
                Vous pourrez ajouter les étudiants, les membres du jury et les projets juste après.
            </p>

            <div class="flex flex-col-reverse sm:flex-row gap-3 pt-6">
                <a href="{{ route('jiri.index') }}"
                   class="sm:flex-1 text-center border border-blue-800 text-blue-800 rounded-lg py-3 hover:bg-blue-50">
                    Annuler
                </a>
                <button type="submit"
                        class="sm:flex-1 bg-blue-800 text-white rounded-lg py-3 hover:bg-blue-900 cursor-pointer">
                    Créer l'épreuve
                </button>
            </div>
        </form>
    </div>
</div>
