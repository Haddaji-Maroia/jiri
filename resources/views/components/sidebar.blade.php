<div class="flex">
    <aside class="w-56 h-screen sticky top-0 bg-white flex flex-col p-6">
        <a href="{{ route('dashboard') }}">
            <div class="text-2xl font-bold text-blue-800 mb-10 px-3 flex flex-col justify-center items-center ">
                <x-icons.hat-logo/>
                JIRI
            </div>
        </a>

        <nav class="flex flex-col gap-2">
            <a href="{{ route('jiri.index') }}">
                <div class="flex gap-3 px-3 py-2 rounded-lg text-gray-800 hover:bg-gray-100 ">
                    <x-icons.jiri-svg/>
                    {{ __('titles.jiris') }}
                </div>
            </a>

            <a href="{{ route('contacts') }}">
                <div class="flex gap-3 px-3 py-2 rounded-lg text-gray-800 hover:bg-gray-100 ">
                    <x-icons.contacts-svg/>
                    {{ __('titles.contacts') }}
                </div>
            </a>

            <a href="{{ route('projects') }}">
                <div class="flex gap-3 px-3 py-2 rounded-lg text-gray-800 hover:bg-gray-100 ">
                    <x-icons.projects-svg/>
                    {{__('titles.projects')}}
                </div>
            </a>

        </nav>

        <nav class="mt-auto flex flex-col gap-2">
            <a href="#">
                <div class="flex gap-3 px-3 py-2 rounded-lg text-gray-800 hover:bg-gray-100">
                    <x-icons.settings-svg/>
                    {{__('titles.settings')}}
                </div>
            </a>
            <a href="{{ route('account') }}">
                <div class="flex gap-3 px-3 py-2 rounded-lg text-gray-800 hover:bg-gray-100 ">
                    <x-icons.account-svg/>
                    {{__('titles.account')}}
                </div>
            </a>
        </nav>
    </aside>

</div>
