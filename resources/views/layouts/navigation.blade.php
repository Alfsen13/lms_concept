<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-white transition-all duration-300">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16 gap-4">
            <!-- Logo -->
            <div class="shrink-0">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:shadow-lg transition-shadow duration-300">
                        <span class="text-white font-bold text-lg">📚</span>
                    </div>
                    <span class="font-bold text-lg text-gray-900 hidden sm:inline">{{ config('app.name', 'LMS') }}</span>
                </a>
            </div>

            <!-- Navigation Links (Desktop) -->
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('dashboard') }}" class="px-3 py-2 text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-blue-600 bg-blue-50 rounded-lg' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg' }}">
                    Dashboard
                </a>
                <a href="{{ route('classes.index') }}" class="px-3 py-2 text-sm font-medium transition-all duration-200 {{ request()->routeIs('classes.*') ? 'text-blue-600 bg-blue-50 rounded-lg' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg' }}">
                    Classes
                </a>
                @if(Auth::user()->isOperator())
                    <a href="{{ route('admin') }}" class="px-3 py-2 text-sm font-medium transition-all duration-200 {{ request()->routeIs('admin') ? 'text-blue-600 bg-blue-50 rounded-lg' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg' }}">
                        Admin
                    </a>
                @endif
                @if(Auth::user()->isGuru())
                    <a href="{{ route('teacher') }}" class="px-3 py-2 text-sm font-medium transition-all duration-200 {{ request()->routeIs('teacher') ? 'text-blue-600 bg-blue-50 rounded-lg' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg' }}">
                        Teacher
                    </a>
                @endif
                @if(Auth::user()->isMurid())
                    <a href="{{ route('student') }}" class="px-3 py-2 text-sm font-medium transition-all duration-200 {{ request()->routeIs('student') ? 'text-blue-600 bg-blue-50 rounded-lg' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg' }}">
                        Student
                    </a>
                @endif
            </div>

            <!-- Settings Dropdown (Desktop) -->
            <div class="hidden md:flex items-center gap-4">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors duration-200 rounded-lg hover:bg-gray-100">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center gap-2">
                <button @click="open = ! open" class="p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-gray-100">
        <div class="px-6 py-3 space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('dashboard') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:bg-gray-100' }} transition-colors duration-200">
                Dashboard
            </a>
            <a href="{{ route('classes.index') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('classes.*') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:bg-gray-100' }} transition-colors duration-200">
                Classes
            </a>
            @if(Auth::user()->isOperator())
                <a href="{{ route('admin') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('admin') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:bg-gray-100' }} transition-colors duration-200">
                    Admin
                </a>
            @endif
            @if(Auth::user()->isGuru())
                <a href="{{ route('teacher') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('teacher') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:bg-gray-100' }} transition-colors duration-200">
                    Teacher
                </a>
            @endif
            @if(Auth::user()->isMurid())
                <a href="{{ route('student') }}" class="block px-3 py-2 text-sm font-medium rounded-lg {{ request()->routeIs('student') ? 'text-blue-600 bg-blue-50' : 'text-gray-600 hover:bg-gray-100' }} transition-colors duration-200">
                    Student
                </a>
            @endif
        </div>

        <!-- Mobile Settings Options -->
        <div class="px-6 py-4 border-t border-gray-100">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="text-sm font-bold text-blue-600">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <div>
                    <div class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-2">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                    {{ __('Profile') }}
                </a>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="w-full text-left px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
