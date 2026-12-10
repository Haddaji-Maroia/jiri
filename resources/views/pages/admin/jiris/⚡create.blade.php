<?php

use App\Livewire\Forms\JiriForm;
use App\Models\Jiri;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('components.layouts.admin')]
class extends Component {
    public JiriForm $form;

    public function save()
    {
         $jiri =  $this->form->store();

        return $this->redirect(route('jiri.show', $jiri));
    }
};
?>

<div>
    <div class="bg-white rounded-2xl p-8 w-full h-full flex flex-col">
        <div class="flex justify-between mb-1 ">
            <h2 class="font-semibold text-lg">Nouvelle épreuve</h2>
        </div>
        <p class="text-gray-600 mb-8">Créez une nouvelle épreuve pour organiser votre jury.</p>

        <form class="flex flex-col h-full " wire:submit.prevent="save">

            <x-label-and-input type="text" model="form.name" name="form.name" placeholder="Ex. Projets Web S3">
                Nom de l'épreuve
            </x-label-and-input>

            <x-label-and-input type="date" model="form.date" name="form.date">
                Date
            </x-label-and-input>

            <x-label-and-input type="time" model="form.begins_at" name="form.begins_at">
                Heure de début
            </x-label-and-input>

            <x-label-and-input type="time" model="form.ends_at" name="form.ends_at">
                Heure de fin
            </x-label-and-input>

            <button type="submit"
                    class="w-full self-end mt-auto bg-blue-800 text-white rounded-lg py-3 cursor-pointer">
                Créer l'épreuve
            </button>
        </form>
    </div>
</div>


