<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Regional Dashboard - ' . ($region->name ?? 'Region')) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <!-- Total Schools -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-2xl font-bold text-blue-600">{{ $stats['total_schools'] ?? 18 }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Total Schools</div>
                    </div>
                </div>

                <!-- Total Teachers -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-2xl font-bold text-green-600">{{ $stats['total_teachers'] ?? 450 }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Total Teachers</div>
                    </div>
                </div>

                <!-- Total Students -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-2xl font-bold text-purple-600">{{ $stats['total_students'] ?? 12500 }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Total Students</div>
                    </div>
                </div>

                <!-- Pending Approvals -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-2xl font-bold text-orange-600">{{ $stats['pending_approvals'] ?? 5 }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Pending Approvals</div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Districts Overview</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">District</th>
                                    <th class="px-4 py-2 text-center">Schools</th>
                                    <th class="px-4 py-2 text-center">Teachers</th>
                                    <th class="px-4 py-2 text-center">Students</th>
                                    <th class="px-4 py-2 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($districts ?? [] as $district)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-4 py-3">{{ $district->name }}</td>
                                        <td class="px-4 py-3 text-center">{{ $district->schools_count ?? 0 }}</td>
                                        <td class="px-4 py-3 text-center">0</td>
                                        <td class="px-4 py-3 text-center">0</td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="{{ route('districts.show', $district->id) }}" class="text-blue-600 hover:underline">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                                            No districts found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <a href="{{ route('schools.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-center">
                            View Schools
                        </a>
                        <a href="{{ route('teachers.index') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-center">
                            View Teachers
                        </a>
                        <a href="{{ route('districts.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 text-center">
                            View Districts
                        </a>
                        <a href="{{ route('approvals.index') }}" class="px-4 py-2 bg-orange-600 text-white rounded hover:bg-orange-700 text-center">
                            Pending Approvals
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
