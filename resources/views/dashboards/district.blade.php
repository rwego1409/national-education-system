<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('District Dashboard - ' . ($district->name ?? 'District')) }}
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
                        <div class="text-gray-600 dark:text-gray-400">Teachers</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-purple-600">{{ $stats['total_students'] }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Students</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-orange-600">{{ round($stats['total_students'] / max($stats['total_teachers'], 1), 1) }}</div>
                        <div class="text-gray-600 dark:text-gray-400">Pupil/Teacher Ratio</div>
                    </div>
                </div>
            </div>

            <!-- Schools Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Schools in District</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">School Name</th>
                                    <th class="px-4 py-2 text-center">Teachers</th>
                                    <th class="px-4 py-2 text-center">Students</th>
                                    <th class="px-4 py-2 text-center">Level</th>
                                    <th class="px-4 py-2 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($schools ?? [] as $school)
                                    <tr class="border-b dark:border-gray-700">
                                        <td class="px-4 py-3 font-semibold">{{ $school->name }}</td>
                                        <td class="px-4 py-3 text-center">{{ rand(5, 30) }}</td>
                                        <td class="px-4 py-3 text-center">{{ rand(100, 800) }}</td>
                                        <td class="px-4 py-3 text-center">{{ $school->level ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="{{ route('schools.show', $school->id) }}" class="text-blue-600 hover:underline text-xs">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">No schools found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
