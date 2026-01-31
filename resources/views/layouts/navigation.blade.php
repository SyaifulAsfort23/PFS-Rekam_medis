<nav x-data="{ open: false }" class="bg-gradient-to-r from-indigo-600 to-purple-600 border-b-4 border-indigo-700 shadow-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center space-x-8">
                <!-- Logo/Title -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <span class="text-2xl">🏥</span>
                        <span class="text-white font-bold text-lg hidden sm:block">Rekam Medis</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:bg-indigo-700 hover:text-white">
                        📊 Dashboard
                    </x-nav-link>

                    @if(Auth::user()->role === 'superadmin')
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="text-white hover:bg-indigo-700 hover:text-white">
                            👥 User
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('pasien.index')" :active="request()->routeIs('pasien.*')" class="text-white hover:bg-indigo-700 hover:text-white">
                            👥 Pasien
                        </x-nav-link>
                        <x-nav-link :href="route('dokter.index')" :active="request()->routeIs('dokter.*')" class="text-white hover:bg-indigo-700 hover:text-white">
                            👨‍⚕️ Dokter
                        </x-nav-link>
                        <x-nav-link :href="route('obat.index')" :active="request()->routeIs('obat.*')" class="text-white hover:bg-indigo-700 hover:text-white">
                            💊 Obat
                        </x-nav-link>
                        <x-nav-link :href="route('rekam-medis.index')" :active="request()->routeIs('rekam-medis.*')" class="text-white hover:bg-indigo-700 hover:text-white">
                            📋 Rekam Medis
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                <!-- User Info -->
                <div class="text-right">
                    <p class="text-white font-semibold text-sm">{{ Auth::user()->name }}</p>
                    <p class="text-indigo-100 text-xs">{{ ucfirst(Auth::user()->role) }}</p>
                </div>

                <!-- Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-700 hover:bg-indigo-800 focus:outline-none transition ease-in-out duration-150">
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="text-gray-800 hover:bg-indigo-50">
                            ⚙️ Profile
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')" class="text-gray-800 hover:bg-red-50"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                🚪 Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-indigo-700 focus:outline-none focus:bg-indigo-700 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:bg-indigo-700">
                📊 Dashboard
            </x-responsive-nav-link>

            @if(Auth::user()->role === 'superadmin')
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="text-white hover:bg-indigo-700">
                    👥 User
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('pasien.index')" :active="request()->routeIs('pasien.*')" class="text-white hover:bg-indigo-700">
                    👥 Pasien
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('dokter.index')" :active="request()->routeIs('dokter.*')" class="text-white hover:bg-indigo-700">
                    👨‍⚕️ Dokter
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('obat.index')" :active="request()->routeIs('obat.*')" class="text-white hover:bg-indigo-700">
                    💊 Obat
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('rekam-medis.index')" :active="request()->routeIs('rekam-medis.*')" class="text-white hover:bg-indigo-700">
                    📋 Rekam Medis
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-indigo-700">
            <div class="px-4 py-2">
                <div class="text-white font-medium text-base">{{ Auth::user()->name }}</div>
                <div class="text-indigo-100 text-sm">{{ ucfirst(Auth::user()->role) }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-white hover:bg-indigo-700">
                    ⚙️ Profile
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="text-white hover:bg-red-700">
                        🚪 Logout
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
