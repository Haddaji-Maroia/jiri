<?php

namespace App\Livewire\Forms;

use App\Models\Contact;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ContactForm extends Form
{
    public ?Contact $contact = null;

    #[Validate('required|min:2')]
    public string $firstname = '';

    #[Validate('required|min:2')]
    public string $lastname = '';

    #[Validate('required|email')]
    public string $email = '';

    public function store(): Contact
    {
        $this->validate();

        return auth()->user()->contacts()->create([
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'email' => $this->email,
        ]);
    }

    public function setContact(Contact $contact)
    {
        $this->contact = $contact;

        $this->firstname = $contact->firstname;
        $this->lastname = $contact->lastname;
        $this->email = $contact->email;
    }

    public function update()
    {
        $this->validate();

        $this->contact->update(
            $this->only(['firstname', 'lastname', 'email'])
        );
    }
}
