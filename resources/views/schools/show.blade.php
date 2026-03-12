<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $school->name }}</h1>
                    @if($school->status == 'operational')
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-semibold rounded-full">Operational</span>
                    @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-800 text-sm font-semibold rounded-full">{{ ucfirst($school->status) }}</span>
                    @endif
                </div>
                <p class="text-gray-600">{{ $school->type ? ucfirst($school->type) : 'School' }} • {{ $school->ownership ? ucfirst($school->ownership) : 'Unknown Ownership' }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('schools.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="arrow-left" size="18" />
                    <span>Back to Schools</span>
                </a>
                <a href="{{ route('reports.school.pdf', $school) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 text-white bg-red-600 hover:bg-red-700 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="file-text" size="18" />
                    <span>Download PDF Report</span>
                </a>
                <a href="{{ route('schools.edit', $school) }}" 
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                    <x-lucide-icon name="edit" size="18" />
                    <span>Edit School</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Teachers Card -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-teal transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center">
                        <x-lucide-icon name="users" size="24" class="text-white" />
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_teachers'] }}</div>
                <div class="text-sm text-gray-600">Active Teachers</div>
                <div class="mt-2 text-xs text-gray-500">{{ $stats['male_teachers'] }} M / {{ $stats['female_teachers'] }} F</div>
            </div>
        </div>

        <!-- Students Card -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-teal transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center">
                        <x-lucide-icon name="graduation-cap" size="24" class="text-white" />
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_students'] }}</div>
                <div class="text-sm text-gray-600">Active Students</div>
                <div class="mt-2 text-xs text-gray-500">{{ $stats['male_students'] }} M / {{ $stats['female_students'] }} F</div>
            </div>
        </div>

        <!-- Classrooms Card -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-teal transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                        <x-lucide-icon name="building" size="24" class="text-white" />
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">{{ $school->classroom_count ?? 0 }}</div>
                <div class="text-sm text-gray-600">Classrooms</div>
                @if($school->student_capacity)
                    <div class="mt-2 text-xs text-gray-500">Capacity: {{ $school->student_capacity }}</div>
                @endif
            </div>
        </div>

        <!-- Infrastructure Card -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-teal transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center">
                        <x-lucide-icon name="hammer" size="24" class="text-white" />
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_infrastructure'] }}</div>
                <div class="text-sm text-gray-600">Infrastructure Items</div>
            </div>
        </div>

        <!-- Assets Card -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden hover:shadow-teal transition-all duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center">
                        <x-lucide-icon name="package" size="24" class="text-white" />
                    </div>
                </div>
                <div class="text-3xl font-bold text-gray-900 mb-1">{{ $stats['total_assets'] }}</div>
                <div class="text-sm text-gray-600">Assets & Equipment</div>
                @if($stats['assets_value'] > 0)
                    <div class="mt-2 text-xs text-gray-500">Total Value: TZS {{ number_format($stats['assets_value'], 0) }}</div>
                @endif
            </div>
        </div>
    </div>

    <!-- School Information -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Basic Information -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                <h3 class="text-lg font-semibold text-gray-900">School Information</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-gray-500">School Code</label>
                        <p class="mt-1 text-gray-900 font-semibold">{{ $school->code ?? $school->school_prem ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">EMIS Code</label>
                        <p class="mt-1 text-gray-900 font-semibold">{{ $school->emis_code ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Type</label>
                        <p class="mt-1 text-gray-900">{{ $school->type ? ucfirst($school->type) : 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Ownership</label>
                        <p class="mt-1 text-gray-900">{{ $school->ownership ? ucfirst($school->ownership) : 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Level</label>
                        <p class="mt-1 text-gray-900">{{ $school->level ? ucfirst($school->level) : 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Registered</label>
                        <p class="mt-1 text-gray-900">{{ $school->registered_at ? $school->registered_at->format('M d, Y') : 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Location Information -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                <h3 class="text-lg font-semibold text-gray-900">Location</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="text-sm font-medium text-gray-500">Region</label>
                    <p class="mt-1 text-gray-900 font-semibold">{{ $school->ward?->district?->region?->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">District</label>
                    <p class="mt-1 text-gray-900 font-semibold">{{ $school->ward?->district?->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500">Ward</label>
                    <p class="mt-1 text-gray-900 font-semibold">{{ $school->ward?->name ?? 'N/A' }}</p>
                </div>
                @if($school->address)
                <div>
                    <label class="text-sm font-medium text-gray-500">Address</label>
                    <p class="mt-1 text-gray-900">{{ $school->address }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Gender Distribution Chart -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                <h3 class="text-lg font-semibold text-gray-900">Student & Teacher Gender Distribution</h3>
            </div>
            <div class="p-6">
                <canvas id="genderChart" height="250"></canvas>
            </div>
        </div>

        <!-- Infrastructure Condition Chart -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                <h3 class="text-lg font-semibold text-gray-900">Infrastructure Condition</h3>
            </div>
            <div class="p-6">
                <canvas id="infraConditionChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <!-- Teachers List -->
    @if($teachers->count() > 0)
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Teachers</h3>
            <a href="{{ route('teachers.index') }}?school_id={{ $school->id }}" class="text-teal-600 hover:text-teal-700 text-sm font-medium">
                View All →
            </a>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Gender</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($teachers as $teacher)
                        <tr class="hover:bg-teal-50/50 transition-colors">
                            <td class="px-4 py-4 font-medium text-gray-900">{{ $teacher->name }}</td>
                            <td class="px-4 py-4 text-gray-600">{{ $teacher->email }}</td>
                            <td class="px-4 py-4 text-gray-600">{{ $teacher->gender == 'M' ? 'Male' : 'Female' }}</td>
                            <td class="px-4 py-4">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $teacher->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($teacher->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Infrastructure List -->
    @if($infrastructure->count() > 0)
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Infrastructure</h3>
            <a href="{{ route('infrastructure.index') }}?school_id={{ $school->id }}" class="text-teal-600 hover:text-teal-700 text-sm font-medium">
                View All →
            </a>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Item Code</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Name</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Condition</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($infrastructure as $item)
                        <tr class="hover:bg-teal-50/50 transition-colors">
                            <td class="px-4 py-4 font-medium text-gray-900">{{ $item->item_code }}</td>
                            <td class="px-4 py-4 text-gray-600">{{ $item->category }}</td>
                            <td class="px-4 py-4 text-gray-600">{{ $item->name ?? $item->sub_category }}</td>
                            <td class="px-4 py-4 text-center">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $item->condition == 'new' || $item->condition == 'good' ? 'bg-green-100 text-green-800' : 
                                       ($item->condition == 'fair' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($item->condition == 'poor' ? 'bg-orange-100 text-orange-800' : 'bg-red-100 text-red-800')) }}">
                                    {{ ucfirst($item->condition) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $item->status == 'active' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Assets & Equipment List -->
    @if($assets->count() > 0)
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-purple-50/50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <x-lucide-icon name="package" size="20" class="text-purple-600" />
                <h3 class="text-lg font-semibold text-gray-900">Assets & Equipment</h3>
            </div>
            <a href="{{ route('assets.index') }}?school_id={{ $school->id }}" class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                View All →
            </a>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Asset Code</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Category</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Quantity</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Condition</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-700 uppercase">Value</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($assets as $asset)
                        <tr class="hover:bg-purple-50/50 transition-colors">
                            <td class="px-4 py-4 font-mono font-semibold text-purple-700">
                                <a href="{{ route('assets.show', $asset) }}" class="hover:underline">{{ $asset->asset_code }}</a>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-medium text-gray-900">{{ $asset->name }}</div>
                                @if($asset->brand || $asset->model)
                                    <div class="text-xs text-gray-500">{{ $asset->brand }} {{ $asset->model }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-gray-600">{{ $asset->category }}</td>
                            <td class="px-4 py-4 text-center font-semibold text-gray-900">{{ $asset->quantity }}</td>
                            <td class="px-4 py-4 text-center">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                    {{ $asset->condition == 'new' || $asset->condition == 'excellent' ? 'bg-green-100 text-green-800' : 
                                       ($asset->condition == 'good' ? 'bg-blue-100 text-blue-800' : 
                                       ($asset->condition == 'fair' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($asset->condition == 'poor' ? 'bg-orange-100 text-orange-800' : 'bg-red-100 text-red-800'))) }}">
                                    {{ ucfirst($asset->condition) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right font-semibold text-gray-900">
                                @if($asset->total_value)
                                    TZS {{ number_format($asset->total_value, 0) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    @push('scripts')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        // Gender Distribution Chart
        const genderCtx = document.getElementById('genderChart');
        new Chart(genderCtx, {
            type: 'bar',
            data: {
                labels: ['Teachers', 'Students'],
                datasets: [{
                    label: 'Male',
                    data: [{{ $stats['male_teachers'] }}, {{ $stats['male_students'] }}],
                    backgroundColor: '#3B82F6',
                    borderRadius: 8
                }, {
                    label: 'Female',
                    data: [{{ $stats['female_teachers'] }}, {{ $stats['female_students'] }}],
                    backgroundColor: '#EC4899',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Infrastructure Condition Chart
        const infraCtx = document.getElementById('infraConditionChart');
        new Chart(infraCtx, {
            type: 'doughnut',
            data: {
                labels: ['New', 'Good', 'Fair', 'Poor', 'Critical'],
                datasets: [{
                    data: [
                        {{ $infraConditions['new'] }},
                        {{ $infraConditions['good'] }},
                        {{ $infraConditions['fair'] }},
                        {{ $infraConditions['poor'] }},
                        {{ $infraConditions['critical'] }}
                    ],
                    backgroundColor: ['#10B981', '#34D399', '#FBBF24', '#F59E0B', '#EF4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
