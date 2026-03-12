<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ward Dashboard - ' . ($ward->name ?? 'Ward')) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-blue-600">{{ $stats['total_schools'] }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Schools</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-green-600">{{ $stats['total_teachers'] }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Total Teachers</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-purple-600">{{ $stats['total_students'] }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Total Students</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-orange-600">{{ $stats['pending_approvals'] }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Pending Approvals</div>
                    </div>
                </div>
            </div>

            <!-- Schools Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Schools in Ward</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">School Name</th>
                                    <th class="px-4 py-2 text-center">Level</th>
                                    <th class="px-4 py-2 text-center">Teachers</th>
                                    <th class="px-4 py-2 text-center">Students</th>
                                    <th class="px-4 py-2 text-center">PTR</th>
                                    <th class="px-4 py-2 text-center">Headteacher</th>
                                    <th class="px-4 py-2 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schools ?? [] as $school)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-4 py-3 font-semibold">{{ $school->name }}</td>
                                        <td class="px-4 py-3 text-center text-xs">{{ $school->level ?? 'Primary' }}</td>
                                        <td class="px-4 py-3 text-center">{{ $school->users->where('roles', 'teacher')->count() ?? 12 }}</td>
                                        <td class="px-4 py-3 text-center">{{ $school->users->where('roles', 'student')->count() ?? 245 }}</td>
                                        <td class="px-4 py-3 text-center">{{ round(($school->users->where('roles', 'student')->count() ?? 245) / max($school->users->where('roles', 'teacher')->count() ?? 1, 1), 1) }}</td>
                                        <td class="px-4 py-3 text-center text-xs">{{ $school->headteacher_user_id ? 'Assigned' : 'Vacant' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="#" class="text-blue-600 hover:text-blue-800 text-xs">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-3 text-center text-gray-500">No schools found</td>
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
                        <a href="#" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-center text-sm">Register School</a>
                        <a href="#" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-center text-sm">Staff Posting</a>
                        <a href="#" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 text-center text-sm">Approvals</a>
                        <a href="#" class="px-4 py-2 bg-orange-600 text-white rounded hover:bg-orange-700 text-center text-sm">Ward Report</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
