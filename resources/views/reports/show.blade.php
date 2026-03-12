<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <a href="{{ route('reports.index') }}" class="text-blue-600 hover:text-blue-900 inline-flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg> Back to Reports</a>
                        <div class="mt-4">
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-3 py-1 rounded mb-3">{{ $report['type'] }}</span>
                            <h2 class="text-3xl font-bold">{{ $report['title'] }}</h2>
                            <p class="text-gray-600 mt-2">{{ $report['description'] }}</p>
                        </div>
                    </div>

                    @if($report['id'] == 'user-summary')
                        <div class="grid grid-cols-4 gap-4 mb-8">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Total Users</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $report['summary']['total_users'] }}</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Active</p>
                                <p class="text-3xl font-bold text-green-600">{{ $report['summary']['active_users'] }}</p>
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Inactive</p>
                                <p class="text-3xl font-bold text-red-600">{{ $report['summary']['inactive_users'] }}</p>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Pending</p>
                                <p class="text-3xl font-bold text-yellow-600">{{ $report['summary']['pending_users'] }}</p>
                            </div>
                        </div>

                        <table class="w-full border-collapse border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Role</th>
                                    <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Active</th>
                                    <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Inactive</th>
                                    <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Pending</th>
                                    <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($report['roleStats'] as $role => $stats)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-3 font-medium">{{ ucfirst(str_replace('_', ' ', $role)) }}</td>
                                        <td class="border border-gray-300 px-4 py-3 text-center">{{ $stats['active'] }}</td>
                                        <td class="border border-gray-300 px-4 py-3 text-center">{{ $stats['inactive'] }}</td>
                                        <td class="border border-gray-300 px-4 py-3 text-center">{{ $stats['pending'] }}</td>
                                        <td class="border border-gray-300 px-4 py-3 text-center font-semibold">{{ $stats['active'] + $stats['inactive'] + $stats['pending'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @elseif($report['id'] == 'schools-overview')
                        <div class="grid grid-cols-5 gap-4 mb-8">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Total Schools</p>
                                <p class="text-3xl font-bold">{{ $report['summary']['total_schools'] }}</p>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Primary</p>
                                <p class="text-3xl font-bold">{{ $report['summary']['primary_schools'] }}</p>
                            </div>
                            <div class="bg-indigo-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Secondary</p>
                                <p class="text-3xl font-bold">{{ $report['summary']['secondary_schools'] }}</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Combined</p>
                                <p class="text-3xl font-bold">{{ $report['summary']['combined_schools'] }}</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Active</p>
                                <p class="text-3xl font-bold text-green-600">{{ $report['summary']['active_schools'] }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-8">
                            <div>
                                <h3 class="text-lg font-bold mb-4">Schools by Region</h3>
                                <table class="w-full border-collapse border border-gray-300">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Region</th>
                                            <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($report['regionBreakdown'] as $region)
                                            <tr class="hover:bg-gray-50">
                                                <td class="border border-gray-300 px-4 py-3">{{ $region->name }}</td>
                                                <td class="border border-gray-300 px-4 py-3 text-center font-semibold">{{ $region->schools_count }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div>
                                <h3 class="text-lg font-bold mb-4">Schools by District</h3>
                                <table class="w-full border-collapse border border-gray-300 text-sm">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border border-gray-300 px-4 py-3 text-left font-semibold">District</th>
                                            <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($report['districtBreakdown'] as $district)
                                            <tr class="hover:bg-gray-50">
                                                <td class="border border-gray-300 px-4 py-3">{{ $district->name }}</td>
                                                <td class="border border-gray-300 px-4 py-3 text-center font-semibold">{{ $district->schools_count }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    @elseif($report['id'] == 'infrastructure-status')
                        <div class="grid grid-cols-4 gap-4 mb-8">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Total Items</p>
                                <p class="text-3xl font-bold">{{ $report['summary']['total_items'] }}</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Active</p>
                                <p class="text-3xl font-bold text-green-600">{{ $report['summary']['active'] }}</p>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Under Repair</p>
                                <p class="text-3xl font-bold text-yellow-600">{{ $report['summary']['under_repair'] }}</p>
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Condemned</p>
                                <p class="text-3xl font-bold text-red-600">{{ $report['summary']['condemned'] }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-8">
                            <div>
                                <h3 class="text-lg font-bold mb-4">Infrastructure by Condition</h3>
                                <table class="w-full border-collapse border border-gray-300">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Condition</th>
                                            <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($report['conditionBreakdown'] as $condition => $count)
                                            <tr class="hover:bg-gray-50">
                                                <td class="border border-gray-300 px-4 py-3 capitalize">{{ $condition }}</td>
                                                <td class="border border-gray-300 px-4 py-3 text-center font-semibold">{{ $count }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div>
                                <h3 class="text-lg font-bold mb-4">Infrastructure by Category</h3>
                                <table class="w-full border-collapse border border-gray-300">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Category</th>
                                            <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($report['categoryBreakdown'] as $item)
                                            <tr class="hover:bg-gray-50">
                                                <td class="border border-gray-300 px-4 py-3">{{ $item->category }}</td>
                                                <td class="border border-gray-300 px-4 py-3 text-center font-semibold">{{ $item->count }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    @elseif($report['id'] == 'staffing-analysis')
                        <div class="grid grid-cols-3 gap-4 mb-8">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Total Teachers</p>
                                <p class="text-3xl font-bold text-blue-600">{{ $report['summary']['total_teachers'] }}</p>
                            </div>
                            <div class="bg-indigo-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Headteachers</p>
                                <p class="text-3xl font-bold text-indigo-600">{{ $report['summary']['total_headteachers'] }}</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Managers</p>
                                <p class="text-3xl font-bold text-purple-600">{{ $report['summary']['total_managers'] }}</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-bold mb-4">Teachers by Status</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-green-100 p-4 rounded">
                                    <p class="text-gray-600 text-sm font-medium">Active</p>
                                    <p class="text-2xl font-bold text-green-600">{{ $report['teachersByStatus']['active'] }}</p>
                                </div>
                                <div class="bg-red-100 p-4 rounded">
                                    <p class="text-gray-600 text-sm font-medium">Inactive</p>
                                    <p class="text-2xl font-bold text-red-600">{{ $report['teachersByStatus']['inactive'] }}</p>
                                </div>
                            </div>
                        </div>

                    @elseif($report['id'] == 'students-enrollment')
                        <div class="grid grid-cols-3 gap-4 mb-8">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Total Students</p>
                                <p class="text-3xl font-bold">{{ $report['summary']['total_students'] }}</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Active</p>
                                <p class="text-3xl font-bold text-green-600">{{ $report['summary']['active_students'] }}</p>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm font-medium">Pending</p>
                                <p class="text-3xl font-bold text-yellow-600">{{ $report['summary']['pending_students'] }}</p>
                            </div>
                        </div>

                    @elseif($report['id'] == 'geographic-distribution')
                        <div class="space-y-8">
                            @foreach($report['regions'] as $region)
                                <div class="border border-gray-300 rounded-lg p-4">
                                    <h3 class="text-lg font-bold mb-4">{{ $region->name }}</h3>
                                    <div class="grid grid-cols-3 gap-4 mb-4">
                                        <div class="bg-blue-50 p-3 rounded">
                                            <p class="text-sm text-gray-600">Schools</p>
                                            <p class="text-2xl font-bold text-blue-600">{{ $region->schools_count }}</p>
                                        </div>
                                        <div class="bg-indigo-50 p-3 rounded">
                                            <p class="text-sm text-gray-600">Districts</p>
                                            <p class="text-2xl font-bold text-indigo-600">{{ $region->districts_count }}</p>
                                        </div>
                                    </div>
                                    @if($region->districts->count())
                                        <table class="w-full border-collapse border border-gray-300 text-sm">
                                            <thead class="bg-gray-100">
                                                <tr>
                                                    <th class="border border-gray-300 px-3 py-2 text-left font-semibold">District</th>
                                                    <th class="border border-gray-300 px-3 py-2 text-center font-semibold">Schools</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($region->districts as $district)
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="border border-gray-300 px-3 py-2">{{ $district->name }}</td>
                                                        <td class="border border-gray-300 px-3 py-2 text-center">{{ $district->schools_count }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Report data not available</p>
                    @endif
                </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
