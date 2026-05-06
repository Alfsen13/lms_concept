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
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
            <!-- Logo & Header -->
            <div class="mb-8 text-center">
                <a href="/" class="inline-flex items-center gap-2 group mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:shadow-lg transition-shadow">
                        <span class="text-white font-bold text-xl">📚</span>
                    </div>
                    <span class="font-bold text-2xl text-gray-900 hidden sm:inline">{{ config('app.name', 'LMS') }}</span>
                </a>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ config('app.name', 'LMS') }}</h1>
                <p class="text-gray-600 text-sm">Learning Management System</p>
            </div>

            <!-- Auth Card -->
            <div class="w-full max-w-md">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-6">
                    {{ $slot }}
                </div>

                <!-- Footer Info -->
                <p class="text-center text-sm text-gray-500 mt-6">
                    Learning made simple and accessible for everyone.
                </p>
            </div>
        </div>
    </body>
</html>
