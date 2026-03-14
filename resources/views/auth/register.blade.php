<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full"
                          type="text"
                          name="name"
                          :value="old('name')"
                          required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                          type="password"
                          name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                          type="password"
                          name="password_confirmation"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900"
               href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <!-- 🔥 SOCIAL REGISTER -->
    <div class="mt-6">
        <div class="text-center text-gray-500 text-sm mb-3">
            — Или зарегистрироваться через —
        </div>

        <div class="flex flex-col gap-3">

            <!-- Google -->
            <a href="{{ url('/auth/google') }}"
               class="w-full flex justify-center items-center px-4 py-2 rounded-md shadow-sm bg-red-500 text-white hover:bg-red-600 transition">
                🔴 Регистрация через Google
            </a>

            <!-- GitHub -->
            <a href="{{ url('/auth/github') }}"
               class="w-full flex justify-center items-center px-4 py-2 rounded-md shadow-sm bg-gray-800 text-white hover:bg-black transition">
                ⚫ Регистрация через GitHub
            </a>

        </div>
    </div>

</x-guest-layout>
