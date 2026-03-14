<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- LEFT SIDE --}}
            <div class="flex items-center space-x-8">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="text-xl font-bold text-gray-800 dark:text-gray-200">
                    BookingApp
                </a>

                {{-- Main Links --}}
                <div class="hidden sm:flex space-x-6">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('companies.index')" :active="request()->routeIs('companies.*')">
                        Companies
                    </x-nav-link>

                </div>
            </div>


            {{-- RIGHT SIDE --}}
            <div class="hidden sm:flex sm:items-center sm:space-x-4">

                @auth

                    {{-- Dropdown --}}
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-800">
                                {{ auth()->user()?->name }}
                                <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                    <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                                 onclick="event.preventDefault(); this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>

                @else

                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-800">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Register
                    </a>

                @endauth

            </div>


            {{-- MOBILE BUTTON --}}
            <div class="sm:hidden flex items-center">
                <button @click="open = ! open" class="text-gray-500 hover:text-gray-700">
                    ☰
                </button>
            </div>

        </div>
    </div>


    {{-- MOBILE MENU --}}
    <div x-show="open" class="sm:hidden px-4 pb-4">

        <div class="space-y-2">

            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('companies.index')">
                Companies
            </x-responsive-nav-link>

        </div>

        @auth
            <div class="mt-4 border-t pt-4">
                <div class="text-sm font-medium text-gray-800 dark:text-gray-200">
                    {{ auth()->user()?->name }}
                </div>
                <div class="text-sm text-gray-500">
                    {{ auth()->user()?->email }}
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="text-red-600 hover:text-red-800 text-sm">
                        Log Out
                    </button>
                </form>
            </div>
        @endauth

        @guest
            <div class="mt-4 space-y-2">
                <a href="{{ route('login') }}" class="block text-gray-600">
                    Login
                </a>
                <a href="{{ route('register') }}" class="block text-blue-600">
                    Register
                </a>
            </div>
        @endguest

    </div>

</nav>
