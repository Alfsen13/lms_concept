<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LMS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <script>
            // Initialize navbar scroll effect
            document.addEventListener('DOMContentLoaded', function() {
                const navbar = document.querySelector('nav');
                if (navbar) {
                    window.addEventListener('scroll', function() {
                        if (window.scrollY > 0) {
                            navbar.classList.add('shadow-md', 'border-b', 'border-gray-100');
                            navbar.classList.remove('bg-white/0');
                        } else {
                            navbar.classList.remove('shadow-md', 'border-b', 'border-gray-100');
                            navbar.classList.add('bg-white/0');
                        }
                    });
                }
            });
        </script>
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            @include('layouts.navigation')

            <!-- Main Content with Sidebar -->
            <div class="flex flex-1 overflow-hidden">
                <!-- Sidebar -->
                @include('layouts.sidebar')

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto">
                    <!-- Page Heading -->
                    @isset($header)
                        <header class="bg-white border-b border-gray-100">
                            <div class="max-w-7xl mx-auto py-8 px-6">
                                <h1 class="text-3xl font-bold text-gray-900">{{ $header }}</h1>
                            </div>
                        </header>
                    @endisset

                    <!-- Page Body -->
                    <div class="max-w-7xl mx-auto py-12 px-6">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
