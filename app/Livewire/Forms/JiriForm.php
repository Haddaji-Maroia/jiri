<?php

namespace App\Livewire\Forms;

use App\Models\Jiri;
use Livewire\Attributes\Validate;
use Livewire\Form;

class JiriForm extends Form
{
    public ?Jiri $jiri;

    #[Validate('required|min:3')]
    public string $name = '';

    #[Validate('required|date')]
    public string $date = '';

    #[Validate('required')]
    public string $begins_at = '';

    #[Validate('required')]
    public string $ends_at = '';



    public function save()
    {

        //dd($this->name);
        $this->validate();

        $jiri = auth()->user()->jiris()->create([
            'name' => $this->name,
            'date' => $this->date,
            'begins_at' => $this->begins_at,
            'ends_at' => $this->ends_at
        ]);

        //dd($jiri);
    }

    public function store(): Jiri
    {
        $this->validate();

        return auth()->user()->jiris()->create([
            'name' => $this->name,
            'date' => $this->date,
            'begins_at' => $this->begins_at,
            'ends_at' => $this->ends_at
        ]);
    }

    public function setJiri(Jiri $jiri)
    {
        $this->jiri = $jiri;

        $this->name = $jiri->name;
        $this->date = $jiri->date;
        $this->begins_at = $jiri->begins_at;
        $this->ends_at = $jiri->ends_at;

    }

    public function update()
    {
        $this->validate();

        $this->jiri->update(
            $this->only(['name', 'date', 'begins_at', 'ends_at'])
        );
    }
}
