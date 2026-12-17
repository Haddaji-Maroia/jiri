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
        <h1 class="text-2xl font-semibold mb-1">{{ __('titles.new-jiri') }}</h1>
        <p class="text-gray-500 mb-8">{{ __('messages.new-jiri-subtitle') }}</p>

        <form wire:submit="save" class="space-y-2">

            <x-forms.label-and-input type="text" model="form.name" name="form.name" :placeholder="__('forms.jiri-name-placeholder')">
                {{ __('forms.jiri-name') }}
            </x-forms.label-and-input>

            <x-forms.label-and-input type="date" model="form.date" name="form.date">
                {{ __('forms.date') }}
            </x-forms.label-and-input>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-forms.label-and-input type="time" model="form.begins_at" name="form.begins_at">
                        {{ __('forms.begins-at') }}
                    </x-forms.label-and-input>
                </div>
                <div>
                    <x-forms.label-and-input type="time" model="form.ends_at" name="form.ends_at">
                        {{ __('forms.ends-at') }}
                    </x-forms.label-and-input>
                </div>
            </div>

            <p class="text-sm text-gray-400 pt-2">
                {{ __('messages.add-later') }}
            </p>

            <div class="flex flex-col-reverse sm:flex-row gap-3 pt-6">
                <a href="{{ route('jiri.index') }}"
                   class="sm:flex-1 text-center border border-blue-800 text-blue-800 rounded-lg py-3 hover:bg-blue-50">
                    {{ __('actions.cancel') }}
                </a>
                <button type="submit"
                        class="sm:flex-1 bg-blue-800 text-white rounded-lg py-3 hover:bg-blue-900 cursor-pointer">
                    {{ __('actions.create-jiri') }}
                </button>
            </div>
        </form>
    </div>
</div>
