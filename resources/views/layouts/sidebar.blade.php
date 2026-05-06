<!-- Sidebar -->
<aside class="hidden lg:flex lg:flex-col w-72 bg-white border-r border-gray-100">
    <nav class="flex-1 px-6 py-8 space-y-1 overflow-y-auto">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h2a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h2a1 1 0 001-1V9m-9 9l2 2m4-4l2 2" />
            </svg>
            <span class="text-sm">Dashboard</span>
        </a>

        <!-- Classes -->
        <a href="{{ route('classes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-all duration-200 {{ request()->routeIs('classes.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747 0-5.002-4.5-10.747-10-10.747z" />
            </svg>
            <span class="text-sm">Classes</span>
        </a>

        @if(Auth::user()->isGuru())
            <!-- Teacher Section -->
            <div class="pt-6">
                <h3 class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Teacher Panel</h3>
                <a href="{{ route('classes.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 font-medium transition-all duration-200">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="text-sm">Create Class</span>
                </a>
                @if(Auth::user()->isVerified())
                    <a href="{{ route('classes.materials.create', Auth::user()->taughtClasses->first() ?? '#') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 font-medium transition-all duration-200" onclick="if(this.href.includes('#')) {alert('Create a class first'); return false;}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="text-sm">Upload Material</span>
                    </a>
                @else
                    <div class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-400 cursor-not-allowed font-medium">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span class="text-sm">Upload Material (pending)</span>
                    </div>
                @endif
            </div>
        @endif

        @if(Auth::user()->isMurid())
            <!-- Student Section -->
            <div class="pt-6">
                <h3 class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">My Learning</h3>
                <a href="{{ route('classes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 font-medium transition-all duration-200">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span class="text-sm">My Enrollments</span>
                </a>
            </div>
        @endif

        @if(Auth::user()->isOperator())
            <!-- Operator Section -->
            <div class="pt-6">
                <h3 class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Admin Controls</h3>
                <a href="{{ route('admin') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} font-medium transition-all duration-200">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 8.646 4 4 0 010-8.646M3 20.228V19a6 6 0 0112 0v1.228M16 6.5a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span class="text-sm">Teacher Verification</span>
                </a>
            </div>
        @endif
    </nav>

    <!-- Sidebar Footer -->
    <div class="border-t border-gray-100 p-4 bg-gray-50">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->role ?? 'User' }}</p>
            </div>
        </div>
    </div>
</aside>
        <a href="{{ route('classes.index') }}" class="flex items-center px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-50">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747 0-5.002-4.5-10.747-10-10.747z" />
            </svg>
            <span class="text-sm font-medium">Classes</span>
        </a>
    </nav>
</aside>
