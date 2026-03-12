<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('School Dashboard - ' . ($school->name ?? 'School')) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-blue-600">{{ $stats['total_teachers'] }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Total Teachers</div>
                        <div class="text-xs mt-2">{{ $stats['male_teachers'] }} M / {{ $stats['female_teachers'] }} F</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-green-600">{{ $stats['total_students'] }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Total Students</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-purple-600">{{ round($stats['total_students'] / max($stats['total_teachers'], 1), 1) }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Pupil/Teacher Ratio</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-orange-600">5</div>
                        <div class="text-gray-600 dark:text-gray-400">Pending Approvals</div>
                    </div>
                </div>
            </div>

            <!-- Teachers Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Teachers</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">Name</th>
                                    <th class="px-4 py-2 text-center">TSC Number</th>
                                    <th class="px-4 py-2 text-center">Gender</th>
                                    <th class="px-4 py-2 text-center">Qualification</th>
                                    <th class="px-4 py-2 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($teachers ?? [] as $teacher)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-4 py-3 font-semibold">{{ $teacher->name }}</td>
                                        <td class="px-4 py-3 text-center text-xs font-mono">{{ $teacher->tsc_number ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-center">{{ $teacher->gender ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-center">{{ $teacher->education_level ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Active</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">No teachers found</td>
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
                        <a href="#" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-center text-sm">Add Teacher</a>
                        <a href="#" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-center text-sm">Add Student</a>
                        <a href="#" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 text-center text-sm">Infrastructure</a>
                        <a href="#" class="px-4 py-2 bg-orange-600 text-white rounded hover:bg-orange-700 text-center text-sm">Submit Report</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
