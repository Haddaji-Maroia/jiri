<x-layouts.admin>

    <div class="flex justify-between items-center mb-8">
        <input type="search" placeholder="{{ __('messages.search-jiri') }}"
               class="bg-white rounded-lg px-4 py-3 w-72">

        <a href="{{ route('jiri.create') }}" class="btn-main">{{ __('actions.add-jiri') }}</a>
    </div>

    <x-jiri.section title="En cours">
        <x-jiri.card title="Épreuve 16 Juin 2026" students="12" jury="8" status="En cours" />
        <x-jiri.card title="Épreuve 16 Juin 2026" students="12" jury="8" status="En cours" />
    </x-jiri.section>

    <x-jiri.section title="À venir">
        <x-jiri.card title="Épreuve 16 Juin 2026 - 09:00" students="12" jury="8" status="À venir" />
    </x-jiri.section>

    <x-jiri.section title="Terminés">
        <x-jiri.card title="Épreuve 16 Juin 2026 - 09:00" students="12" jury="8" status="Terminé" />
    </x-jiri.section>

    <x-jiri.section title="Archivés">
        <x-jiri.card title="Épreuve 16 Juin 2026 - 09:00" students="12" jury="8" status="Archivé" />
    </x-jiri.section>



</x-layouts.admin>
