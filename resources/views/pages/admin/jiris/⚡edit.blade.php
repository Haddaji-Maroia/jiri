<?php

use App\Livewire\Forms\JiriForm;
use App\Models\Jiri;
use Livewire\Component;

new class extends Component {
    public JiriForm $form;

    public function mount(Jiri $jiri)
    {
        $this->form->setJiri($jiri);
    }

    public function save()
    {
        $this->form->update();

        return $this->redirect('/jiris');
    }
};
?>

<div>

</div>
