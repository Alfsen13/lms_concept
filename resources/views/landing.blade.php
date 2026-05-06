<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'LMS') }} - Learning Management System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 0) {
                navbar.classList.add('shadow-md', 'border-b', 'border-gray-100');
            } else {
                navbar.classList.remove('shadow-md', 'border-b', 'border-gray-100');
            }
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && document.querySelector(href)) {
                    e.preventDefault();
                    document.querySelector(href).scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Alert function for guest users
        function guestAlert() {
            alert('Login untuk akses penuh ke materi pembelajaran.');
        }
    </script>
</head>
<body class="font-sans antialiased bg-white text-gray-900">
    <!-- Navigation Bar -->
    <nav class="sticky top-0 z-50 bg-white transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:shadow-lg transition-shadow">
                        <span class="text-white font-bold text-lg">📚</span>
                    </div>
                    <span class="font-bold text-lg hidden sm:inline text-gray-900">{{ config('app.name', 'LMS') }}</span>
                </a>

                <!-- Menu Items (Desktop) -->
                <div class="hidden md:flex gap-8">
                    <a href="#features" class="text-gray-600 hover:text-blue-600 font-medium transition duration-200">Features</a>
                    <a href="#materials" class="text-gray-600 hover:text-blue-600 font-medium transition duration-200">Materials</a>
                    <a href="#stats" class="text-gray-600 hover:text-blue-600 font-medium transition duration-200">About</a>
                </div>

                <!-- Auth Links -->
                <div class="flex gap-3 items-center">
                    @auth
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors duration-200 rounded-lg hover:bg-gray-100">
                                    <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                @if(auth()->user()->role === 'guru')
                                    <x-dropdown-link :href="route('teacher')">Teacher Panel</x-dropdown-link>
                                @elseif(auth()->user()->role === 'murid')
                                    <x-dropdown-link :href="route('student')">Student Panel</x-dropdown-link>
                                @elseif(auth()->user()->role === 'operator')
                                    <x-dropdown-link :href="route('admin')">Admin Panel</x-dropdown-link>
                                @else
                                    <x-dropdown-link :href="route('dashboard')">Dashboard</x-dropdown-link>
                                @endif
                                
                                <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                        Logout
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors font-semibold text-sm">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="py-20 md:py-28 bg-gradient-to-br from-blue-50 to-indigo-100">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 leading-tight mb-6">
                        Learning Made
                        <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent"> Simple & Modern</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        A modern learning platform with interactive videos, dynamic quizzes, and smart recommendations. Learn at your own pace with personalized guidance.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        @auth
                            <a href="@if(auth()->user()->role === 'guru'){{ route('teacher') }}@elseif(auth()->user()->role === 'murid'){{ route('student') }}@elseif(auth()->user()->role === 'operator'){{ route('admin') }}@else{{ route('dashboard') }}@endif" class="px-8 py-3.5 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors font-semibold text-center shadow-md hover:shadow-lg">
                                Get Started
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="px-8 py-3.5 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition-colors font-semibold text-center shadow-md hover:shadow-lg">
                                Start Learning
                            </a>
                            <a href="#materials" class="px-8 py-3.5 rounded-lg border-2 border-blue-500 text-blue-600 hover:bg-blue-50 transition-colors font-semibold text-center">
                                Explore Materials
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Right Stats Card -->
                <div class="hidden md:block">
                    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 text-white shadow-xl">
                        <div class="space-y-8">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center text-3xl backdrop-blur">📚</div>
                                <div>
                                    <p class="font-bold text-3xl">100+</p>
                                    <p class="text-sm text-white/80">Courses Available</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center text-3xl backdrop-blur">👥</div>
                                <div>
                                    <p class="font-bold text-3xl">10K+</p>
                                    <p class="text-sm text-white/80">Active Students</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center text-3xl backdrop-blur">⭐</div>
                                <div>
                                    <p class="font-bold text-3xl">4.9/5</p>
                                    <p class="text-sm text-white/80">User Rating</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 md:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Powerful Features</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Everything you need for an engaging learning experience</p>
            </div>

    <!-- Materials Section -->
    <section id="materials" class="py-20 md:py-28 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Learning Materials</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Explore our collection of free learning materials</p>
            </div>

            <!-- Materials Grid -->
            @if($publicMaterials->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    @foreach($publicMaterials->take(6) as $material)
                        <x-material-card :material="$material" />
                    @endforeach
                </div>

                <!-- View All Button -->
                <div class="text-center">
                    @auth
                        <a href="{{ route('materials.index') }}" class="px-8 py-3 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition font-semibold inline-block">
                            View All Materials
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="px-8 py-3 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition font-semibold inline-block">
                            Sign Up for Full Access
                        </a>
                    @endauth
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-xl">
                    <p class="text-lg text-gray-600">Learning materials coming soon...</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Classes Section -->
    <section id="stats" class="py-20 md:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Popular Classes</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">Join our latest courses and start learning</p>
            </div>

            <!-- Classes Grid -->
            @if($latestClasses->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    @foreach($latestClasses->take(6) as $class)
                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-lg hover:border-blue-100 overflow-hidden group transition-all duration-300">
                            <!-- Image -->
                            <div class="h-40 bg-gradient-to-br from-indigo-400 to-purple-600 flex items-center justify-center text-4xl group-hover:scale-105 transition-transform duration-300">
                                🎓
                            </div>

                            <!-- Content -->
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">{{ $class->name }}</h3>
                                <p class="text-sm text-gray-600 mb-3">
                                    <span class="font-semibold">Instructor:</span> {{ $class->teacher->name ?? 'N/A' }}
                                </p>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                    {{ $class->description ?? 'Interactive learning class' }}
                                </p>

                                <!-- Action Button -->
                                @auth
                                    <a href="{{ route('classes.show', $class->id) }}" class="block w-full px-4 py-2.5 rounded-lg bg-indigo-500 text-white hover:bg-indigo-600 transition-colors duration-200 text-center font-semibold text-sm">
                                        View Class
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="block w-full px-4 py-2.5 rounded-lg bg-indigo-500 text-white hover:bg-indigo-600 transition-colors duration-200 text-center font-semibold text-sm">
                                        Login to View
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-gray-50 rounded-xl">
                    <p class="text-lg text-gray-600">Classes coming soon...</p>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 md:py-28 bg-gradient-to-r from-blue-600 to-indigo-600">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to Start Your Learning Journey?</h2>
            <p class="text-xl text-blue-100 mb-10">Join now and get access to thousands of quality learning materials</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @auth
                    <a href="@if(auth()->user()->role === 'guru'){{ route('teacher') }}@elseif(auth()->user()->role === 'murid'){{ route('student') }}@elseif(auth()->user()->role === 'operator'){{ route('admin') }}@else{{ route('dashboard') }}@endif" class="px-8 py-3.5 rounded-lg bg-white text-blue-600 hover:bg-gray-100 transition-colors font-semibold shadow-md hover:shadow-lg">
                        Open Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-8 py-3.5 rounded-lg bg-white text-blue-600 hover:bg-gray-100 transition-colors font-semibold shadow-md hover:shadow-lg">
                        Sign Up Now
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-3.5 rounded-lg border-2 border-white text-white hover:bg-white/10 transition-colors font-semibold">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">📚</span>
                        </div>
                        <span class="font-bold text-white">{{ config('app.name', 'LMS') }}</span>
                    </div>
                    <p class="text-sm leading-relaxed">Modern learning platform for the digital generation</p>
                </div>

                <!-- Navigation -->
                <div>
                    <h4 class="font-semibold text-white mb-4 text-sm uppercase">Navigation</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features" class="hover:text-white transition">Features</a></li>
                        <li><a href="#materials" class="hover:text-white transition">Materials</a></li>
                        <li><a href="#stats" class="hover:text-white transition">Classes</a></li>
                    </ul>
                </div>

                <!-- Information -->
                <div>
                    <h4 class="font-semibold text-white mb-4 text-sm uppercase">Information</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">About Us</a></li>
                        <li><a href="#" class="hover:text-white transition">Contact</a></li>
                        <li><a href="#" class="hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>

                <!-- Account -->
                <div>
                    <h4 class="font-semibold text-white mb-4 text-sm uppercase">Account</h4>
                    <ul class="space-y-2 text-sm">
                        @auth
                            <li><a href="{{ route('profile.edit') }}" class="hover:text-white transition">Profile</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="hover:text-white transition">Logout</button>
                                </form>
                            </li>
                        @else
                            <li><a href="{{ route('login') }}" class="hover:text-white transition">Login</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-white transition">Register</a></li>
                        @endauth
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-800 pt-8">
                <p class="text-center text-sm text-gray-500">&copy; 2026 {{ config('app.name', 'LMS') }}. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
