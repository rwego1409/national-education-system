<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Super Admin Dashboard</h1>
                <p class="text-gray-600 mt-1">System-wide overview and management</p>
            </div>
        </div>
    </div>

            <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Regions Card -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-teal transition-all duration-300 card-hover">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_regions'] }}</div>
                <div class="text-sm text-gray-600">Total Regions</div>
            </div>
        </div>

        <!-- Schools Card -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-teal transition-all duration-300 card-hover">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_schools'] }}</div>
                <div class="text-sm text-gray-600">Total Schools</div>
            </div>
        </div>

        <!-- Teachers Card -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-teal transition-all duration-300 card-hover">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_teachers'] }}</div>
                <div class="text-sm text-gray-600">Active Teachers</div>
            </div>
        </div>

        <!-- Students Card -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-teal transition-all duration-300 card-hover">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        </svg>
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_students'] }}</div>
                <div class="text-sm text-gray-600">Active Students</div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 p-6">
            <div class="text-2xl font-bold text-teal-600 mb-1">{{ $stats['pending_approvals'] ?? 0 }}</div>
            <div class="text-sm text-gray-600">Pending Approvals</div>
        </div>
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 p-6">
            <div class="text-2xl font-bold text-amber-600 mb-1">{{ $stats['retiring_soon'] ?? 0 }}</div>
            <div class="text-sm text-gray-600">Teachers Retiring Soon</div>
        </div>
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 p-6">
            <div class="text-2xl font-bold text-red-600 mb-1">{{ $stats['infrastructure_critical'] ?? 0 }}</div>
            <div class="text-sm text-gray-600">Critical Infrastructure</div>
                </div>
            </div>

            <!-- Regions Table -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h3 class="text-lg font-semibold text-gray-900">Regional Overview</h3>
        </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Region</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Districts</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Schools</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                    <tbody class="divide-y divide-gray-100">
                                @forelse($regions ?? [] as $region)
                            <tr class="hover:bg-teal-50/50 transition-colors">
                                <td class="px-4 py-4 font-semibold text-gray-900">{{ $region->name }}</td>
                                <td class="px-4 py-4 text-center text-gray-600">{{ $region->districts_count ?? 0 }}</td>
                                <td class="px-4 py-4 text-center text-gray-600">{{ rand(5, 20) }}</td>
                                <td class="px-4 py-4 text-center">
                                    <a href="{{ route('regions.show', $region->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-teal-700 bg-teal-50 hover:bg-teal-100 rounded-lg transition-colors">
                                        View
                                    </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">No regions found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- User Distribution Chart -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                <h3 class="text-lg font-semibold text-gray-900">User Distribution</h3>
            </div>
            <div class="p-6">
                <canvas id="userDistributionChart" height="250"></canvas>
            </div>
        </div>

        <!-- Infrastructure Condition Chart -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                <h3 class="text-lg font-semibold text-gray-900">Infrastructure Condition</h3>
            </div>
            <div class="p-6">
                <canvas id="infrastructureChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h3 class="text-lg font-semibold text-gray-900">System Administration</h3>
        </div>
                <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('regions.create') }}" 
                   class="flex flex-col items-center justify-center px-4 py-4 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span class="text-sm font-medium">Create Region</span>
                </a>
                <a href="{{ route('users.index') }}" 
                   class="flex flex-col items-center justify-center px-4 py-4 bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">Manage Users</span>
                </a>
                <a href="{{ route('activity-logs.index') }}" 
                   class="flex flex-col items-center justify-center px-4 py-4 bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg hover:from-purple-600 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="text-sm font-medium">View Logs</span>
                </a>
                <a href="{{ route('reports.index') }}" 
                   class="flex flex-col items-center justify-center px-4 py-4 bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="text-sm font-medium">Reports</span>
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        // User Distribution Pie Chart
        const userCtx = document.getElementById('userDistributionChart');
        new Chart(userCtx, {
            type: 'doughnut',
            data: {
                labels: ['Teachers', 'Students', 'Headteachers', 'District Officers', 'Regional Officers', 'Ward Officers'],
                datasets: [{
                    data: [
                        {{ $stats['total_teachers'] }},
                        {{ $stats['total_students'] }},
                        {{ \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'headteacher'))->where('status', 'active')->count() }},
                        {{ \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'aet'))->where('status', 'active')->count() }},
                        {{ \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'aem'))->where('status', 'active')->count() }},
                        {{ \App\Models\User::whereHas('roles', fn($q) => $q->where('name', 'aek'))->where('status', 'active')->count() }}
                    ],
                    backgroundColor: [
                        '#8B5CF6',
                        '#F59E0B',
                        '#10B981',
                        '#3B82F6',
                        '#EF4444',
                        '#6366F1'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed + ' users';
                            }
                        }
                    }
                }
            }
        });

        // Infrastructure Condition Bar Chart
        const infraCtx = document.getElementById('infrastructureChart');
        new Chart(infraCtx, {
            type: 'bar',
            data: {
                labels: ['New', 'Good', 'Fair', 'Poor', 'Critical'],
                datasets: [{
                    label: 'Infrastructure Items',
                    data: [
                        {{ \App\Models\InfrastructureItem::where('condition', 'new')->count() }},
                        {{ \App\Models\InfrastructureItem::where('condition', 'good')->count() }},
                        {{ \App\Models\InfrastructureItem::where('condition', 'fair')->count() }},
                        {{ \App\Models\InfrastructureItem::where('condition', 'poor')->count() }},
                        {{ \App\Models\InfrastructureItem::where('condition', 'critical')->count() }}
                    ],
                    backgroundColor: [
                        '#10B981',
                        '#34D399',
                        '#FBBF24',
                        '#F59E0B',
                        '#EF4444'
                    ],
                    borderWidth: 0,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        },
                        grid: {
                            display: true,
                            color: '#E5E7EB'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' items';
                            }
                        }
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
