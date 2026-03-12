<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ERLMS') }} - Education Resource & Lifecycle Management System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-teal-50 via-white to-teal-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <!-- Logo Section -->
            <div class="mb-8">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-teal-600 to-teal-800 flex items-center justify-center shadow-xl ring-4 ring-teal-100 group-hover:ring-teal-200 transition-all duration-300">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-2xl font-bold gradient-text">ERLMS</span>
                        <span class="text-xs text-gray-600 -mt-1">Education Resource Management</span>
                    </div>
                </a>
            </div>

            <!-- Auth Card -->
            <div class="w-full sm:max-w-md">
                <div class="bg-white/80 backdrop-blur-md shadow-xl rounded-2xl border border-white/20 overflow-hidden">
                    <div class="bg-gradient-to-r from-teal-600 to-teal-700 px-6 py-4">
                        <h2 class="text-xl font-bold text-white">{{ $title ?? 'Welcome' }}</h2>
                        @if(isset($subtitle))
                            <p class="text-sm text-teal-100 mt-1">{{ $subtitle }}</p>
                        @endif
                    </div>
                    <div class="px-6 py-6">
                        {{ $slot }}
                    </div>
                </div>
                
                <!-- Footer Links -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600">
                        © {{ date('Y') }} ERLMS. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
