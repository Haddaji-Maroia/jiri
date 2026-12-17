<x-layouts.app>
    <div class="min-h-screen flex items-center justify-center">

        <div class="bg-white rounded-2xl p-8 w-full max-w-md">

            <p class="text-2xl font-bold text-blue-800 mb-6">JIRI</p>

            <h1 class="font-semibold text-lg mb-1">{{ __('auth.register-title') }}</h1>
            <p class="text-sm text-gray-600 mb-8">{{ __('auth.register-subtitle') }}</p>

            <x-auth.form-container action="{{ route('register.store') }}" method="POST">
                @csrf

                <div>
                    <label class="block text-sm mb-2" for="name">{{ __('auth.name') }}</label>
                    <input class="w-full border border-gray-800 rounded-lg px-4 py-2"
                           type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                    >
                    @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-2" for="email">{{ __('auth.email') }}</label>
                    <input class="w-full border border-gray-800 rounded-lg px-4 py-2"
                           type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                    >
                    @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-2" for="password">{{ __('auth.password') }}</label>
                    <input class="w-full border border-gray-800 rounded-lg px-4 py-2"
                           type="password"
                           name="password"
                           id="password">
                    @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm mb-2" for="password-confirmation">{{ __('auth.password-confirmation') }}</label>
                    <input class="w-full border border-gray-800 rounded-lg px-4 py-2"
                           type="password"
                           name="password_confirmation"
                           id="password-confirmation">
                </div>

                <button type="submit"
                        class="w-full bg-blue-800 text-white rounded-lg py-3 mt-2 hover:bg-blue-900 cursor-pointer">
                    {{ __('auth.register-button') }}
                </button>

                <p class="text-sm text-center">
                    {{ __('auth.has-account') }}
                    <a href="{{ route('login') }}" class="text-blue-800 underline">{{ __('auth.login-title') }}</a>
                </p>
            </x-auth.form-container>

        </div>
    </div>
</x-layouts.app>
