<?php

namespace App\Livewire\Forms;

use App\Models\Project;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ProjectForm extends Form
{
    public ?Project $project = null;

    #[Validate('required|min:2')]
    public string $name = '';

    #[Validate('nullable')]
    public string $description = '';

    #[Validate('nullable|url')]
    public string $repo_url = '';

    public function store(): Project
    {
        $this->validate();

        return auth()->user()->projects()->create([
            'name' => $this->name,
            'description' => $this->description,
            'repo_url' => $this->repo_url ?: null,
        ]);
    }

    public function setProject(Project $project)
    {
        $this->project = $project;

        $this->name = $project->name;
        $this->description = $project->description ?? '';
        $this->repo_url = $project->repo_url ?? '';
    }

    public function update()
    {
        $this->validate();

        $this->project->update([
            'name' => $this->name,
            'description' => $this->description,
            'repo_url' => $this->repo_url ?: null,
        ]);
    }
}
