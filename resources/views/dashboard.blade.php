<x-app-layout>
    <div class="space-y-6">
        
        <!-- Page Header with Action Button -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Dashboard</h2>
                <p class="text-gray-600 text-sm mt-1">Welcome to MEMAS. Here's what's happening in your system.</p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            
            <!-- Total Users Card -->
            <div class="bg-white rounded-lg border border-gray-300 p-6 shadow-sm">
                <div class="space-y-2">
                    <p class="text-gray-600 text-sm">Total Users</p>
                    <p class="text-3xl font-bold text-gray-900">0</p>
                    <p class="text-green-600 text-xs font-medium">↑ 12% from last month</p>
                </div>
            </div>

            <!-- Schools Card -->
            <div class="bg-white rounded-lg border border-gray-300 p-6 shadow-sm">
                <div class="space-y-2">
                    <p class="text-gray-600 text-sm">Schools</p>
                    <p class="text-3xl font-bold text-gray-900">0</p>
                    <p class="text-green-600 text-xs font-medium">↑ 8% from last month</p>
                </div>
            </div>

            <!-- Teachers Card -->
            <div class="bg-white rounded-lg border border-gray-300 p-6 shadow-sm">
                <div class="space-y-2">
                    <p class="text-gray-600 text-sm">Teachers</p>
                    <p class="text-3xl font-bold text-gray-900">0</p>
                    <p class="text-green-600 text-xs font-medium">↑ 5% from last month</p>
                </div>
            </div>

            <!-- Students Card -->
            <div class="bg-white rounded-lg border border-gray-300 p-6 shadow-sm">
                <div class="space-y-2">
                    <p class="text-gray-600 text-sm">Students</p>
                    <p class="text-3xl font-bold text-gray-900">0</p>
                    <p class="text-green-600 text-xs font-medium">↑ 3% from last month</p>
                </div>
            </div>
        </div>

        <!-- Tables Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Main Table -->
            <div class="lg:col-span-2 bg-white rounded-lg border border-gray-300 shadow-sm overflow-hidden">
                <div class="border-b border-gray-300 px-6 py-4 flex items-center justify-between bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Entries</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-300">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Code</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">District</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-300">
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-900">No data available</td>
                                <td class="px-6 py-4 text-gray-500">-</td>
                                <td class="px-6 py-4 text-gray-500">-</td>
                                <td class="px-6 py-4 text-gray-500">-</td>
                                <td class="px-6 py-4 text-gray-500">-</td>
                                <td class="px-6 py-4 text-gray-500">-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-300 flex items-center justify-between text-xs text-gray-600">
                    <span>Showing 0 of 0 entries</span>
                    <div class="flex gap-2">
                        <button class="px-3 py-1 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">Previous</button>
                        <button class="px-3 py-1 border border-gray-300 rounded bg-gray-100 text-gray-900">1</button>
                        <button class="px-3 py-1 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">Next</button>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg border border-gray-300 shadow-sm overflow-hidden">
                <div class="border-b border-gray-300 px-6 py-4 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                </div>
                <div class="p-6 space-y-3">
                    <button class="w-full flex items-center gap-3 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition text-sm font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add User
                    </button>
                    <button class="w-full flex items-center gap-3 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition text-sm font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        New School
                    </button>
                    <button class="w-full flex items-center gap-3 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition text-sm font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        View Reports
                    </button>
                    <button class="w-full flex items-center gap-3 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition text-sm font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5A2.25 2.25 0 008.25 22.5h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 5.25h3m-3 3h3m-3 3h3M9 15.75h6"></path>
                        </svg>
                        Settings
                    </button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
