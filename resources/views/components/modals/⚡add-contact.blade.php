<?php

use App\Models\Jiri;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {

    public ?Jiri $jiri = null;

    public bool $open = false;
    public string $role = 'evaluated';
    public string $search = '';

    public string $newFirstname = '';
    public string $newLastname = '';
    public string $newEmail = '';

    public ?string $editingId = null;

    #[On('open-add-contact')]
    public function openModal(string $role = 'evaluated'): void
    {
        $this->role = $role;
        $this->search = '';
        $this->open = true;
    }

    #[Computed]
    public function availableContacts()
    {
        if (! $this->jiri) {
            return collect();
        }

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
        if ($this->editingId) {
            return __('titles.edit-contact');
        }

        if (! $this->jiri) {
            return __('titles.new-contact');
        }

        if ($this->role === 'evaluated') {
            return __('actions.add-student');
        }

        return __('actions.add-member');
    }

    public function attachContact(string $contactId): void
    {
        if ($this->jiri) {
            $this->jiri->contacts()->attach($contactId, ['role' => $this->role]);
        }

        $this->dispatch('contact-added');
    }

    public function createContact(): void
    {
        $this->validate([
            'newFirstname' => 'required|min:2',
            'newLastname' => 'required|min:2',
            'newEmail' => 'required|email',
        ]);

        if ($this->editingId) {
            auth()->user()->contacts()->findOrFail($this->editingId)->update([
                'firstname' => $this->newFirstname,
                'lastname' => $this->newLastname,
                'email' => $this->newEmail,
            ]);

            $this->dispatch('contact-added');
            $this->reset(['editingId', 'newFirstname', 'newLastname', 'newEmail']);
            $this->open = false;

            return;
        }

        $contact = auth()->user()->contacts()->create([
            'firstname' => $this->newFirstname,
            'lastname' => $this->newLastname,
            'email' => $this->newEmail,
        ]);

        $this->attachContact($contact->id);

        $this->reset(['newFirstname', 'newLastname', 'newEmail']);

        if (! $this->jiri) {
            $this->open = false;
        }
    }

    #[On('edit-contact')]
    public function editContact(string $id): void
    {
        $contact = auth()->user()->contacts()->findOrFail($id);

        $this->editingId = $contact->id;
        $this->newFirstname = $contact->firstname;
        $this->newLastname = $contact->lastname;
        $this->newEmail = $contact->email;
        $this->open = true;
    }
};
?>

<div>
    <x-modals.modal :show="$open" close="$set('open', false)"
                    :title="$this->title">

        <input type="search" wire:model.live="search"
               placeholder="{{ __('messages.search-contact') }}"
               class="w-full border rounded-lg px-4 py-2 mb-3">

        <div class="space-y-2 mb-6 max-h-34 overflow-y-auto">
            @forelse ($this->availableContacts as $contact)
                <div wire:key="available-{{ $contact->id }}" class="flex items-center justify-between gap-3 border rounded-lg p-3">
                    <div class="min-w-0">
                        <p class="font-medium">{{ $contact->lastname }} {{ $contact->firstname }}</p>
                        <p class="text-sm text-gray-400 truncate">{{ $contact->email }}</p>
                    </div>
                    <button type="button" wire:click="attachContact('{{ $contact->id }}')"
                            class="shrink-0 text-blue-800 border border-blue-800 rounded-lg px-3 py-1 text-sm hover:bg-blue-50 cursor-pointer">
                        {{ __('actions.add') }}
                    </button>
                </div>
            @empty
                <p class="text-sm text-gray-500">{{ __('messages.no-contact-available') }}</p>
            @endforelse
        </div>

        <p class="text-sm font-semibold mb-3 pt-4 border-t">{{ __('messages.or-create-contact') }}</p>

        <form wire:submit="createContact" class="space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <input type="text" wire:model="newFirstname" placeholder="{{ __('table.firstname') }}" class="w-full border rounded-lg px-4 py-2">
                    @error('newFirstname') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <input type="text" wire:model="newLastname" placeholder="{{ __('table.lastname') }}" class="w-full border rounded-lg px-4 py-2">
                    @error('newLastname') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <input type="email" wire:model="newEmail" placeholder="{{ __('table.email') }}" class="w-full border rounded-lg px-4 py-2">
                @error('newEmail') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full bg-blue-800 text-white rounded-lg py-3 hover:bg-blue-900 cursor-pointer">
                {{ __('actions.create-and-add') }}
            </button>
        </form>
    </x-modals.modal>
</div>
