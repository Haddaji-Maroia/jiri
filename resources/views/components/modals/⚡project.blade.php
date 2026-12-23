<?php

use App\Livewire\Forms\ProjectForm;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public ProjectForm $form;
    public bool $open = false;

    #[On('create-project')]
    public function create(): void
    {
        $this->form->reset();

        $this->resetValidation();

        $this->open = true;
    }

    #[On('edit-project')]
    public function edit(string $id): void
    {
        $project = auth()->user()->projects()->findOrFail($id);

        $this->form->setProject($project);
        $this->resetValidation();
        $this->open = true;
    }

    public function save(): void
    {
        if ($this->form->project) {
            $this->form->update();
        } else {
            $this->form->store();
        }

        $this->dispatch('project-saved');
        $this->open = false;
    }
};
?>

<div>
    <x-modals.modal :show="$open" close="$set('open', false)"
                    :title="$form->project ? __('titles.edit-project') : __('titles.add-project')">

        <form wire:submit="save" class="space-y-5">
            <div>
                <label for="name" class="block mb-2">{{ __('forms.project-name') }}</label>
                <input id="name" type="text" wire:model="form.name" placeholder="{{ __('forms.project-name-placeholder') }}"
                       class="w-full border border-gray-800 rounded-lg px-4 py-3">
                @error('form.name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block mb-2">{{ __('table.description') }}</label>
                <textarea id="description" wire:model="form.description" rows="3"
                          placeholder="{{ __('forms.project-description-placeholder') }}"
                          class="w-full border border-gray-800 rounded-lg px-4 py-3"></textarea>
            </div>

            <div>
                <label for="repo_url" class="block mb-2">{{ __('forms.specifications') }}</label>
                <input id="repo_url" type="url" wire:model="form.repo_url" placeholder="https://github.com/..."
                       class="w-full border border-gray-800 rounded-lg px-4 py-3">
                @error('form.repo_url') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full bg-blue-800 text-white rounded-lg py-3 hover:bg-blue-900 cursor-pointer">
                {{ $form->project ? __('actions.save') : __('actions.add') }}
            </button>
        </form>
    </x-modals.modal>
</div>
