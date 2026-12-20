<?php

use App\Livewire\Forms\ContactForm;
use App\Models\Jiri;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public Jiri $jiri;
    public ContactForm $form;

    public bool $open = false;
    public string $role = 'evaluated';
    public string $search = '';

    public array $selected = [];


    #[On('open-add-contact')]
    public function openModal(string $role = 'evaluated'): void
    {
        $this->role = $role;
        $this->search = '';
        $this->form->reset();
        $this->resetValidation();
        $this->open = true;

        $this->selected = [];
    }

    public function attachSelected(): void
    {
        // nessun contatto spuntato: non faccio niente
        if (empty($this->selected)) {
            return;
        }

        // collego tutti i contatti spuntati, con lo stesso ruolo
        $this->jiri->contacts()->attach($this->selected, ['role' => $this->role]);

        $this->dispatch('contact-added');
        $this->open = false;
    }

    #[Computed]
    public function availableContacts()
    {
        return auth()->user()->contacts()
            ->whereDoesntHave('jiris', function ($query) {
                $query->where('jiris.id', $this->jiri->id);
            })
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('firstname', 'like', '%' . $this->search . '%')
                        ->orWhere('lastname', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('lastname')
            ->limit(8)
            ->get();
    }

    #[Computed]
    public function title(): string
    {
        if ($this->role === 'evaluated') {
            return __('actions.add-student');
        }

        return __('actions.add-member');
    }

    public function attachContact(string $contactId): void
    {
        $this->jiri->contacts()->attach($contactId, ['role' => $this->role]);

        $this->dispatch('contact-added');
    }

    public function createContact(): void
    {
        $contact = $this->form->store();

        $this->attachContact($contact->id);

        $this->form->reset();
    }
};
?>

<div>
    <x-modals.modal :show="$open" close="$set('open', false)" :title="$this->title">

        <input type="search" wire:model.live="search"
               placeholder="{{ __('messages.search-contact') }}"
               class="w-full border rounded-lg px-4 py-2 mb-3">

        <div class="space-y-2 mb-6 max-h-34 overflow-y-auto">
            @forelse ($this->availableContacts as $contact)
                <label wire:key="available-{{ $contact->id }}"
                       class="flex items-center gap-3 border rounded-lg p-3 cursor-pointer hover:bg-blue-50">
                    <input type="checkbox" wire:model.live="selected" value="{{ $contact->id }}">

                    <div class="min-w-0">
                        <p class="font-medium">{{ $contact->lastname }} {{ $contact->firstname }}</p>
                        <p class="text-sm text-gray-400 truncate">{{ $contact->email }}</p>
                    </div>
                </label>
            @empty
                <p class="text-sm text-gray-500">{{ __('messages.no-contact-available') }}</p>
            @endforelse
        </div>

        @if (count($selected) > 0)
            <button type="button" wire:click="attachSelected"
                    class="w-full bg-blue-800 text-white rounded-lg py-3 mb-6 hover:bg-blue-900 cursor-pointer">
                {{ __('actions.add-selected', ['count' => count($selected)]) }}
            </button>
        @endif

        <p class="text-sm font-semibold mb-3 pt-4 border-t">{{ __('messages.or-create-contact') }}</p>

        <form wire:submit="createContact" class="space-y-3">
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
                {{ __('actions.create-and-add') }}
            </button>
        </form>
    </x-modals.modal>
</div>
