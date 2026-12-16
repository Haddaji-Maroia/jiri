<x-layouts.app>
    <div class="min-h-screen flex items-center justify-center px-6">

        <div class="bg-white rounded-2xl p-10 w-full max-w-lg text-center">

            <p class="text-4xl font-bold text-blue-800 mb-8">JIRI</p>

            <h1 class="text-2xl font-semibold mb-3">
                Organisez vos jurys simplement
            </h1>

            <p class="text-gray-600 mb-10 max-w-md mx-auto">
                Préparez vos épreuves, invitez les membres du jury et suivez
                l’évaluation des étudiants en temps réel, depuis un seul outil.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('login') }}"
                   class="bg-blue-800 text-white rounded-lg px-8 py-3 hover:bg-blue-900">
                    M’identifier
                </a>

                <a href="{{ route('register') }}"
                   class="border border-blue-800 text-blue-800 rounded-lg px-8 py-3 hover:bg-blue-50">
                    Créer un compte
                </a>
            </div>

        </div>

    </div>
</x-layouts.app>
