<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ERLMS') }} - Education Resource & Lifecycle Management System</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')

        <script>
            @auth
                window.userId = {{ auth()->user()->id }};
                window.userName = "{{ auth()->user()->name }}";
                window.userRole = "{{ auth()->user()->getRoleNames()->first() ?? 'user' }}";
            @endauth
        </script>
    </head>

    <body class="font-sans antialiased bg-gray-50">
        <div class="min-h-screen flex flex-col overflow-hidden">
            <!-- Fixed Header (changed from sticky to fixed for better compatibility) -->
            <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-200/50 shadow-sm">
                <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                    <!-- Left: Menu Toggle + Logo -->
                    <div class="flex items-center gap-4">
                        <!-- Sidebar Toggle (Mobile & Desktop) -->
                        <button id="sidebar-toggle-btn"
                                class="p-2 rounded-lg text-gray-700 hover:bg-teal-50 hover:text-teal-700 transition-colors"
                                type="button"
                                aria-label="Toggle sidebar">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        
                        <!-- Logo + Text -->
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                            <div class="hidden md:flex items-center gap-2">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-teal-600 to-teal-800 flex items-center justify-center shadow-teal">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-lg font-bold gradient-text">ERLMS</span>
                                    <span class="text-xs text-gray-500 -mt-1">Education Resource Management</span>
                                </div>
                            </div>
                            <div class="md:hidden">
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-teal-600 to-teal-800 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </div>
                    
                    <!-- Center: Page Title (mobile only) -->
                    <h1 class="text-lg font-semibold text-gray-900 md:hidden">Dashboard</h1>

                    <!-- Right: Notifications + Profile Menu -->
                    <div class="flex items-center gap-3">
                        <!-- Notification Bell -->
                        <button id="notif-toggle-btn"
                                type="button"
                                class="relative p-2.5 rounded-lg text-gray-600 hover:bg-teal-50 hover:text-teal-700 transition-colors"
                                aria-label="Notifications">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>

                            <!-- Notification Dropdown -->
                            <div id="notif-dropdown"
                                 class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden z-50">
                                <div class="bg-gradient-to-r from-teal-600 to-teal-700 px-4 py-3">
                                    <p class="text-sm font-semibold text-white">Notifications</p>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    <div class="px-4 py-8 text-center text-gray-500 text-sm">
                                        No new notifications
                                    </div>
                                </div>
                            </div>
                        </button>
                        
                        <!-- Profile Menu -->
                        <div class="relative">
                            <button id="profile-toggle-btn"
                                    type="button"
                                    class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg hover:bg-teal-50 transition-colors group">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center text-sm font-semibold text-white">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="hidden sm:flex flex-col items-start">
                                    <span class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</span>
                                    <span class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', Auth::user()->getRoleNames()->first() ?? 'User')) }}</span>
                                </div>
                                <svg id="profile-chevron" class="w-4 h-4 text-gray-500 group-hover:text-teal-700 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Profile Dropdown -->
                            <div id="profile-dropdown"
                                 class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden z-50">
                                
                                <!-- User Info -->
                                <div class="bg-gradient-to-r from-teal-600 to-teal-700 px-4 py-4">
                                    <p class="text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-teal-100 mt-0.5">{{ ucfirst(str_replace('_', ' ', Auth::user()->getRoleNames()->first() ?? 'User')) }}</p>
                                </div>

                                <!-- Menu Items -->
                                <div class="py-2">
                                    <a href="{{ route('profile.edit') }}"
                                       class="flex items-center gap-3 px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition-colors text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span>Profile Settings</span>
                                    </a>

                                    <form method="POST" action="{{ route('logout') }}" class="block">
                                        @csrf
                                        <button type="submit"
                                                class="w-full flex items-center gap-3 px-4 py-2.5 text-red-600 hover:bg-red-50 transition-colors text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                            </svg>
                                            <span>Log Out</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Global Search Modal (mobile & desktop) -->
            <div x-data="{ open: false, query: '', loading: false, error: '', results: [], debounceTimer: null, triggerSearch() { if (this.query.length < 2) { this.results = []; return; } clearTimeout(this.debounceTimer); this.debounceTimer = setTimeout(() => this.search(), 200); }, search() { this.loading = true; this.error = ''; fetch(\`{{ route('search.people') }}?q=\${encodeURIComponent(this.query)}\`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } }).then(response => { if (!response.ok) throw new Error('Search failed'); return response.json(); }).then(data => { this.results = (data.data || []).map(item => ({ ...item, initials: (item.name || '?').split(' ').map(p => p[0]).join('').substring(0, 2).toUpperCase(), role_label: item.role ? item.role.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'User', status_label: item.status ? item.status.charAt(0).toUpperCase() + item.status.slice(1) : 'Unknown', status_class: item.status === 'active' ? 'bg-green-100 text-green-800' : item.status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800', scope: item.scope_label || null })); }).catch(() => { this.error = 'Unable to search right now. Please try again.'; }).finally(() => { this.loading = false; }); }, close() { this.open = false; this.results = []; this.query = ''; clearTimeout(this.debounceTimer); } }" x-cloak x-show="open" class="fixed inset-0 z-50 flex items-start justify-center p-4 md:p-8 hidden" style="display: none;" @keydown.escape.window="close()">
                <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="close()"></div>
                <div class="relative w-full max-w-3xl bg-white rounded-2xl shadow-2xl border border-gray-100 p-6 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="flex-1">
                            <label for="global-search-modal-input" class="text-sm font-semibold text-gray-700">Search people</label>
                            <div class="mt-1 flex items-center gap-3">
                                <div class="relative flex-1">
                                    <input id="global-search-modal-input"
                                           type="search"
                                           x-model="query"
                                           @input.debounce.250ms="triggerSearch()"
                                           class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 pl-11 text-sm shadow-inner focus:border-teal-500 focus:ring-teal-500"
                                           placeholder="Name, email, phone, TSC number..." />
                                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1012 19.5a7.5 7.5 0 004.65-2.85z"></path>
                                    </svg>
                                </div>
                                <button @click="triggerSearch()"
                                        class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-gradient-to-r from-teal-600 to-teal-700 text-white font-semibold shadow-md hover:shadow-lg transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1012 19.5a7.5 7.5 0 004.65-2.85z"></path>
                                    </svg>
                                    <span>Search</span>
                                </button>
                            </div>
                        </div>
                        <button @click="close()" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="border rounded-xl border-gray-200 max-h-[420px] overflow-y-auto divide-y divide-gray-100">
                        <template x-if="loading">
                            <div class="px-4 py-4 text-sm text-gray-600 flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke-width="4"></circle>
                                    <path class="opacity-75" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M4 12a8 8 0 018-8"></path>
                                </svg>
                                <span>Searching...</span>
                            </div>
                        </template>
                        <template x-if="!loading && results.length === 0 && query.length >= 2">
                            <div class="px-4 py-4 text-sm text-gray-500">
                                No matches found.
                            </div>
                        </template>
                        <template x-if="error">
                            <div class="px-4 py-4 text-sm text-red-600" x-text="error"></div>
                        </template>
                        <template x-for="person in results" :key="person.id">
                            <a :href="person.show_url" class="flex items-start gap-3 px-4 py-4 hover:bg-teal-50 transition-colors">
                                <div class="h-11 w-11 rounded-full bg-gradient-to-br from-teal-500 to-teal-700 text-white font-semibold flex items-center justify-center">
                                    <span x-text="person.initials"></span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900" x-text="person.name"></p>
                                    <p class="text-xs text-gray-500 truncate" x-text="person.email || person.phone || 'No contact info'"></p>
                                    <div class="flex flex-wrap gap-2 mt-2">
                                        <span class="inline-flex items-center px-2 py-0.5 text-[11px] rounded-full bg-purple-100 text-purple-800" x-text="person.role_label"></span>
                                        <template x-if="person.scope">
                                            <span class="inline-flex items-center px-2 py-0.5 text-[11px] rounded-full bg-teal-100 text-teal-800" x-text="person.scope"></span>
                                        </template>
                                        <span class="inline-flex items-center px-2 py-0.5 text-[11px] rounded-full" :class="person.status_class" x-text="person.status_label"></span>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-400 flex items-center gap-1">
                                    <span>Open</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>
            </div>

            <div class="flex flex-1 overflow-hidden mt-20">
                <!-- Dark Teal Sidebar -->
                <aside id="sidebar" 
                       class="bg-gradient-to-b from-teal-900 via-teal-800 to-teal-900 border-r border-teal-700/50 flex flex-col fixed z-30 transform transition-all duration-300 ease-in-out -translate-x-full shadow-2xl"
                       style="width: 288px; height: calc(100vh - 4rem); top: 4rem; transition: all 0.3s ease-in-out;">
                    
                    <!-- Sidebar Header -->
                    <div class="h-20 border-b border-teal-700/50 flex items-center px-6 bg-teal-900/50 backdrop-blur-sm">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center shadow-lg ring-2 ring-teal-400/20 group-hover:ring-teal-400/40 transition-all flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <div class="flex flex-col sidebar-text">
                                <span class="text-lg font-bold text-white whitespace-nowrap">ERLMS</span>
                                <span class="text-xs text-teal-300 -mt-1 whitespace-nowrap">
                                    @if(Auth::user()->scope?->region)
                                        {{ Auth::user()->scope->region->name }} Region
                                    @elseif(Auth::user()->scope?->district)
                                        {{ Auth::user()->scope->district->name }} District
                                    @elseif(Auth::user()->scope?->ward)
                                        {{ Auth::user()->scope->ward->name }} Ward
                                    @elseif(Auth::user()->scope?->school)
                                        {{ Auth::user()->scope->school->name }}
                                    @else
                                        National Level
                                    @endif
                                </span>
                            </div>
                        </a>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto custom-scrollbar">
                        <x-hierarchy-tree />
                    </nav>

                    <!-- Sidebar Footer -->
                    <div class="border-t border-teal-700/50 p-4 space-y-3 bg-teal-900/30 backdrop-blur-sm">
                        <div class="px-2 sidebar-text">
                            <p class="text-xs text-teal-400 uppercase font-bold tracking-wider mb-1">
                                {{ ucfirst(str_replace('_', ' ', Auth::user()->getRoleNames()->first() ?? 'User')) }}
                            </p>
                            <p class="text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-teal-300 mt-1 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="flex gap-2 pt-2 border-t border-teal-700/50">
                            <a href="{{ route('profile.edit') }}" 
                               class="flex-1 flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium text-teal-200 hover:text-white hover:bg-teal-700/50 rounded-lg transition-colors"
                               title="Profile">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span class="sidebar-text">Profile</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                                @csrf
                                <button type="submit" 
                                        class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium text-red-300 hover:text-red-100 hover:bg-red-900/30 rounded-lg transition-colors"
                                        title="Logout">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    <span class="sidebar-text">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>

                <!-- Overlay for mobile sidebar -->
                <div id="sidebar-overlay" 
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm z-20 md:hidden hidden transition-opacity duration-300"></div>

                <!-- Main Content -->
                <main id="main-content" class="flex-1 bg-gray-50 overflow-y-auto transition-all duration-300">
                    <div class="pt-6 p-6 lg:p-8">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        <x-notification-toast />

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log('✅ DOM Content Loaded - Initializing UI');
                
                // Get all elements
                const sidebarToggleBtn = document.getElementById('sidebar-toggle-btn');
                const sidebar = document.getElementById('sidebar');
                const sidebarOverlay = document.getElementById('sidebar-overlay');
                const notifToggleBtn = document.getElementById('notif-toggle-btn');
                const notifDropdown = document.getElementById('notif-dropdown');
                const profileToggleBtn = document.getElementById('profile-toggle-btn');
                const profileDropdown = document.getElementById('profile-dropdown');
                const profileChevron = document.getElementById('profile-chevron');

                // Check if all elements exist
                console.log('Sidebar Toggle Btn:', !!sidebarToggleBtn);
                console.log('Sidebar:', !!sidebar);
                console.log('Notif Toggle Btn:', !!notifToggleBtn);
                console.log('Notif Dropdown:', !!notifDropdown);
                console.log('Profile Toggle Btn:', !!profileToggleBtn);
                console.log('Profile Dropdown:', !!profileDropdown);

                // Initialize sidebar state (open on desktop, closed on mobile)
                const mainContent = document.getElementById('main-content');
                let sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                
                function updateMainContentPadding() {
                    const isDesktop = window.innerWidth >= 768;
                    const isSidebarOpen = !sidebar.classList.contains('-translate-x-full');
                    
                    if (isDesktop && isSidebarOpen && mainContent) {
                        if (sidebar.classList.contains('sidebar-collapsed')) {
                            mainContent.style.marginLeft = '80px'; // collapsed
                        } else {
                            mainContent.style.marginLeft = '288px'; // expanded
                        }
                    } else {
                        mainContent.style.marginLeft = '0';
                    }
                }
                
                function setSidebarWidth(width) {
                    sidebar.style.width = width + 'px';
                }
                
                function toggleSidebarText(hide) {
                    const textElements = sidebar.querySelectorAll('.sidebar-text');
                    textElements.forEach(el => {
                        if (hide) {
                            el.style.display = 'none';
                        } else {
                            el.style.display = '';
                        }
                    });
                }
                
                if (sidebar) {
                    const isDesktop = window.innerWidth >= 768;
                    if (isDesktop) {
                        sidebar.classList.remove('-translate-x-full');
                        // Apply collapsed state if saved
                        if (sidebarCollapsed) {
                            setSidebarWidth(80);
                            sidebar.classList.add('sidebar-collapsed');
                            toggleSidebarText(true);
                        } else {
                            setSidebarWidth(288);
                        }
                        console.log('Desktop detected: Sidebar opened by default');
                    } else {
                        sidebar.classList.add('-translate-x-full');
                        setSidebarWidth(288);
                        console.log('Mobile detected: Sidebar closed by default');
                    }
                    updateMainContentPadding();
                }

                // Sidebar toggle - single click for all devices
                if (sidebarToggleBtn && sidebar) {
                    sidebarToggleBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('Sidebar toggle clicked');
                        const isDesktop = window.innerWidth >= 768;
                        
                        if (!isDesktop) {
                            // Mobile: toggles open/close (slide in/out)
                            const isOpen = !sidebar.classList.contains('-translate-x-full');
                            
                            if (isOpen) {
                                sidebar.classList.add('-translate-x-full');
                                sidebarOverlay.classList.add('hidden');
                                document.body.classList.remove('overflow-hidden');
                            } else {
                                sidebar.classList.remove('-translate-x-full');
                                sidebarOverlay.classList.remove('hidden');
                                document.body.classList.add('overflow-hidden');
                            }
                            updateMainContentPadding();
                        } else {
                            // Desktop: toggles expanded/collapsed (icons only vs full)
                            const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
                            
                            if (isCollapsed) {
                                // Expand
                                setSidebarWidth(288);
                                sidebar.classList.remove('sidebar-collapsed');
                                toggleSidebarText(false);
                                sidebarCollapsed = false;
                                console.log('Sidebar expanded to 288px');
                            } else {
                                // Collapse
                                setSidebarWidth(80);
                                sidebar.classList.add('sidebar-collapsed');
                                toggleSidebarText(true);
                                sidebarCollapsed = true;
                                console.log('Sidebar collapsed to 80px');
                            }
                            
                            localStorage.setItem('sidebarCollapsed', sidebarCollapsed);
                            updateMainContentPadding();
                        }
                    });
                }

                // Overlay click to close sidebar
                if (sidebarOverlay) {
                    sidebarOverlay.addEventListener('click', function() {
                        console.log('Overlay clicked');
                        sidebar.classList.add('-translate-x-full');
                        sidebarOverlay.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                        updateMainContentPadding();
                    });
                }

                // Close sidebar on link click (mobile only)
                if (sidebar) {
                    const sidebarLinks = sidebar.querySelectorAll('a, button[type="submit"]');
                    sidebarLinks.forEach(link => {
                        link.addEventListener('click', () => {
                            if (window.innerWidth < 768) {
                                sidebar.classList.add('-translate-x-full');
                                sidebarOverlay.classList.add('hidden');
                                document.body.classList.remove('overflow-hidden');
                            }
                        });
                    });
                }

                // Handle window resize
                let resizeTimer;
                window.addEventListener('resize', function() {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(function() {
                        const isDesktop = window.innerWidth >= 768;
                        if (isDesktop) {
                            // On desktop, remove overlay if visible
                            sidebarOverlay.classList.add('hidden');
                            document.body.classList.remove('overflow-hidden');
                            // Restore sidebar if it was hidden
                            sidebar.classList.remove('-translate-x-full');
                            // Restore proper width based on collapsed state
                            if (sidebar.classList.contains('sidebar-collapsed')) {
                                setSidebarWidth(80);
                            } else {
                                setSidebarWidth(288);
                            }
                        } else {
                            // On mobile, expand sidebar (remove collapsed state) and close it
                            setSidebarWidth(288);
                            sidebar.classList.remove('sidebar-collapsed');
                            sidebar.classList.add('-translate-x-full');
                            toggleSidebarText(false);
                        }
                        updateMainContentPadding();
                    }, 250);
                });

                // Notification dropdown toggle
                if (notifToggleBtn) {
                    notifToggleBtn.addEventListener('click', function(e) {
                        console.log('Notif toggle clicked');
                        e.stopPropagation();
                        notifDropdown.classList.toggle('hidden');
                        profileDropdown.classList.add('hidden');
                        if (profileChevron) {
                            profileChevron.style.transform = 'rotate(0deg)';
                        }
                    });
                }

                // Profile dropdown toggle
                if (profileToggleBtn) {
                    profileToggleBtn.addEventListener('click', function(e) {
                        console.log('Profile toggle clicked');
                        e.stopPropagation();
                        profileDropdown.classList.toggle('hidden');
                        notifDropdown.classList.add('hidden');
                        if (profileChevron) {
                            profileChevron.style.transform = profileDropdown.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
                        }
                    });
                }

                // Close dropdowns when clicking outside
                document.addEventListener('click', function(e) {
                    if (notifToggleBtn && notifDropdown && !notifToggleBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                        notifDropdown.classList.add('hidden');
                    }
                    if (profileToggleBtn && profileDropdown && !profileToggleBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                        profileDropdown.classList.add('hidden');
                        if (profileChevron) {
                            profileChevron.style.transform = 'rotate(0deg)';
                        }
                    }
                });

                // Close dropdowns on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        if (notifDropdown) notifDropdown.classList.add('hidden');
                        if (profileDropdown) profileDropdown.classList.add('hidden');
                        if (profileChevron) {
                            profileChevron.style.transform = 'rotate(0deg)';
                        }
                    }
                });

                console.log('✅ All event listeners initialized');
            });

            // Smooth scroll behavior
            document.documentElement.style.scrollBehavior = 'smooth';
        </script>
        @stack('scripts')
    </body>
</html>
