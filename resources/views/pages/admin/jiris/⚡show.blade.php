<?php

use App\Models\Jiri;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Layout('components.layouts.admin')]
class extends Component {

 public Jiri $jiri;

};
?>

<div>
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-xl font-semibold">
            {{ $jiri->name }}
        </h1>
        <x-ui.buttons.add-button>Ajouter un projet</x-ui.buttons.add-button>

    </div>

    <div class="mb-8">

        <h2 class="font-semibold mb-3 ml-1">
            Projets
        </h2>

        <div class="space-y-3">

            <div class="bg-white rounded-xl p-4">
                <h3 class="font-semibold mb-1">
                    Portfolio
                </h3>

                <p class="text-gray-600">
                    Lorem Ipsum is simply dummy text of the printing
                    and typesetting industry. Lorem Ipsum has been
                    the industry's standard dummy text ever since 1960,
                    when an unknown printer took a galley.
                </p>
            </div>

            <div class="bg-white rounded-xl p-4">
                <h3 class="font-semibold mb-1">
                    Site Client
                </h3>

                <p class="text-gray-600">
                    Lorem Ipsum is simply dummy text of the printing
                    and typesetting industry. Lorem Ipsum has been
                    the industry's standard dummy text ever since 1960,
                    when an unknown printer took a galley.
                </p>
            </div>

        </div>

    </div>

    <div class="grid grid-cols-2 gap-8">

        <div>

            <h2 class="font-semibold mb-3">
                Étudiants
            </h2>

            <div class="space-y-3">

                <div class="bg-white rounded-lg p-3 flex items-center gap-3">

                    <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center">
                        <span class="text-xs font-semibold">MA</span>
                    </div>

                    <div>
                        <h3 class="font-medium">
                            Miele Alessia
                        </h3>
                        <p class="text-gray-400">
                            déjà présente en 2025
                        </p>
                    </div>

                </div>

                <div class="bg-white rounded-lg p-3 flex items-center gap-3">

                    <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center">
                        <span class="text-xs font-semibold">MA</span>
                    </div>

                    <div>
                        <h3 class="font-medium">Miele Alessia</h3>
                        <p class="text-gray-400">nouveau contact</p>
                    </div>

                </div>

                <div class="bg-white rounded-lg p-3 flex items-center gap-3">

                    <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center">
                        <span class="text-xs font-semibold">MA</span>
                    </div>

                    <div>
                        <h3 class="font-medium">Miele Alessia</h3>
                        <p class="text-gray-400">nouveau contact</p>
                    </div>

                </div>


            </div>

            <x-ui.buttons.add-button>Ajouter un étudiant</x-ui.buttons.add-button>


        </div>

        <div>

            <h2 class="font-semibold mb-3">
                Membres jury
            </h2>

            <div class="space-y-3">

                <div class="bg-white rounded-lg p-3 flex items-center gap-3">

                    <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center">
                        <span class="text-xs font-semibold">ML</span>
                    </div>

                    <div>
                        <h3 class="font-medium">
                            Marie Leroy
                        </h3>
                        <p class="text-gray-400">
                            déjà présente en 2025
                        </p>
                    </div>

                </div>

                <div class="bg-white rounded-lg p-3 flex items-center gap-3">

                    <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center">
                        <span class="text-xs font-semibold">MA</span>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium">Miele Alessia</h3>
                        <p class="text-gray-400">nouveau contact</p>
                    </div>

                </div>

                <div class="bg-white rounded-lg p-3 flex items-center gap-3">

                    <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center">
                        <span class="text-xs font-semibold">MA</span>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium">Miele Alessia</h3>
                        <p class="text-gray-400">nouveau contact</p>
                    </div>

                </div>

            </div>

            <x-ui.buttons.add-button>Ajouter un membre</x-ui.buttons.add-button>

        </div>

    </div>
</div>
