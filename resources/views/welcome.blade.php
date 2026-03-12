<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ERLMS - Education Resource & Lifecycle Management System</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
            @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-teal-50 via-white to-teal-50">
        <div class="min-h-screen flex flex-col">
            <!-- Navigation -->
            <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-teal-600 to-teal-800 flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xl font-bold gradient-text">ERLMS</span>
                                <p class="text-xs text-gray-600 -mt-1">Education Resource Management</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                    @auth
                                <a href="{{ url('/dashboard') }}" 
                                   class="px-4 py-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                            Dashboard
                        </a>
                    @else
                                <a href="{{ route('login') }}" 
                                   class="px-4 py-2 text-gray-700 hover:text-teal-700 font-medium transition-colors">
                            Log in
                        </a>
                        @if (Route::has('register'))
                                    <a href="{{ route('register') }}" 
                                       class="px-4 py-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                                Register
                            </a>
                        @endif
                    @endauth
                        </div>
                    </div>
                </div>
                </nav>

            <!-- Hero Section -->
            <main class="flex-1">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
                    <div class="text-center mb-16">
                        <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 mb-6">
                            Education Resource & Lifecycle
                            <span class="gradient-text">Management System</span>
                        </h1>
                        <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-8">
                            A unified digital platform providing a single source of truth for all resources in the education ecosystem across Tanzania, starting with the Mara region.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            @auth
                                <a href="{{ url('/dashboard') }}" 
                                   class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white rounded-xl font-semibold shadow-xl hover:shadow-2xl transition-all duration-200 text-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Go to Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" 
                                   class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white rounded-xl font-semibold shadow-xl hover:shadow-2xl transition-all duration-200 text-lg">
                                    Get Started
                                </a>
                                <a href="#features" 
                                   class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white hover:bg-gray-50 text-teal-700 border-2 border-teal-600 rounded-xl font-semibold transition-all duration-200 text-lg">
                                    Learn More
                                </a>
                            @endauth
                        </div>
                    </div>

                    <!-- Features Grid -->
                    <div id="features" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-20">
                        <!-- Feature 1 -->
                        <div class="bg-white rounded-xl shadow-soft border border-gray-100 p-8 hover:shadow-teal transition-all duration-300 card-hover">
                            <div class="h-14 w-14 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Human Resources</h3>
                            <p class="text-gray-600">Complete lifecycle management of teachers, staff, and administrators with tracking, verification, and status management.</p>
                        </div>

                        <!-- Feature 2 -->
                        <div class="bg-white rounded-xl shadow-soft border border-gray-100 p-8 hover:shadow-teal transition-all duration-300 card-hover">
                            <div class="h-14 w-14 rounded-lg bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Student Management</h3>
                            <p class="text-gray-600">Track students from admission to graduation, including transfers, dropouts, and comprehensive lifecycle management.</p>
                        </div>

                        <!-- Feature 3 -->
                        <div class="bg-white rounded-xl shadow-soft border border-gray-100 p-8 hover:shadow-teal transition-all duration-300 card-hover">
                            <div class="h-14 w-14 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Infrastructure Tracking</h3>
                            <p class="text-gray-600">Complete inventory of classrooms, laboratories, equipment, and facilities with maintenance logs and inspection workflows.</p>
                </div>

                        <!-- Feature 4 -->
                        <div class="bg-white rounded-xl shadow-soft border border-gray-100 p-8 hover:shadow-teal transition-all duration-300 card-hover">
                            <div class="h-14 w-14 rounded-lg bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Data Verification</h3>
                            <p class="text-gray-600">Multi-level verification system ensuring data quality and authenticity with audit trails and photo evidence.</p>
                        </div>

                        <!-- Feature 5 -->
                        <div class="bg-white rounded-xl shadow-soft border border-gray-100 p-8 hover:shadow-teal transition-all duration-300 card-hover">
                            <div class="h-14 w-14 rounded-lg bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Real-Time Analytics</h3>
                            <p class="text-gray-600">Comprehensive dashboards and reports showing student counts, teacher availability, infrastructure conditions, and more.</p>
                        </div>

                        <!-- Feature 6 -->
                        <div class="bg-white rounded-xl shadow-soft border border-gray-100 p-8 hover:shadow-teal transition-all duration-300 card-hover">
                            <div class="h-14 w-14 rounded-lg bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center mb-4">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Hierarchical Access</h3>
                            <p class="text-gray-600">Role-based access control mirroring Tanzania's educational structure from national to school level.</p>
                        </div>
                    </div>

                    <!-- Stats Section -->
                    <div class="mt-20 bg-gradient-to-r from-teal-600 to-teal-700 rounded-2xl shadow-2xl p-12 text-white">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                            <div>
                                <div class="text-4xl font-bold mb-2">4</div>
                                <div class="text-teal-100">Regions</div>
                            </div>
                            <div>
                                <div class="text-4xl font-bold mb-2">24</div>
                                <div class="text-teal-100">Districts</div>
                            </div>
                            <div>
                                <div class="text-4xl font-bold mb-2">205</div>
                                <div class="text-teal-100">Wards</div>
                            </div>
                            <div>
                                <div class="text-4xl font-bold mb-2">5,000+</div>
                                <div class="text-teal-100">Schools</div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-gray-900 text-white py-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <span class="text-xl font-bold">ERLMS</span>
                            </div>
                            <p class="text-gray-400 text-sm">
                                Education Resource & Lifecycle Management System for Tanzania's education ecosystem.
                            </p>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-4">Quick Links</h4>
                            <ul class="space-y-2 text-sm text-gray-400">
                                <li><a href="{{ route('login') }}" class="hover:text-teal-400 transition-colors">Login</a></li>
                                @if (Route::has('register'))
                                    <li><a href="{{ route('register') }}" class="hover:text-teal-400 transition-colors">Register</a></li>
                                @endif
                                <li><a href="#features" class="hover:text-teal-400 transition-colors">Features</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold mb-4">Pilot Region</h4>
                            <p class="text-gray-400 text-sm">
                                Currently deployed in <strong class="text-white">Mara Region</strong>, Tanzania.
                            </p>
                        </div>
                    </div>
                    <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
                        <p>&copy; {{ date('Y') }} ERLMS. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
