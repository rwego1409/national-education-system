<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Student Dashboard - ' . (auth()->user()->name ?? 'Student')) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Profile Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Name</p>
                        <p class="font-semibold">{{ auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Form/Class</p>
                        <p class="font-semibold">Form 3A</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Gender</p>
                        <p class="font-semibold">{{ auth()->user()->gender ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Status</p>
                        <p class="font-semibold"><span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Active</span></p>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-blue-600">85%</div>
                        <div class="text-gray-600 dark:text-gray-400">Overall Average</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-green-600">94%</div>
                        <div class="text-gray-600 dark:text-gray-400">Attendance</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-purple-600">12</div>
                        <div class="text-gray-600 dark:text-gray-400">Subjects</div>
                    </div>
                </div>
            </div>

            <!-- Academic Performance -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Academic Performance (Term 1)</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">Subject</th>
                                    <th class="px-4 py-2 text-center">Teacher</th>
                                    <th class="px-4 py-2 text-center">Score</th>
                                    <th class="px-4 py-2 text-center">Grade</th>
                                    <th class="px-4 py-2 text-center">Class Avg</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-4 py-3 font-semibold">Mathematics</td>
                                    <td class="px-4 py-3 text-center text-xs">Mr. Mwangi</td>
                                    <td class="px-4 py-3 text-center font-semibold">87</td>
                                    <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">A</span></td>
                                    <td class="px-4 py-3 text-center text-xs">76</td>
                                </tr>
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-4 py-3 font-semibold">English</td>
                                    <td class="px-4 py-3 text-center text-xs">Ms. Kariuki</td>
                                    <td class="px-4 py-3 text-center font-semibold">82</td>
                                    <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">A</span></td>
                                    <td class="px-4 py-3 text-center text-xs">73</td>
                                </tr>
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-4 py-3 font-semibold">History</td>
                                    <td class="px-4 py-3 text-center text-xs">Mr. Otieno</td>
                                    <td class="px-4 py-3 text-center font-semibold">78</td>
                                    <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">B+</span></td>
                                    <td class="px-4 py-3 text-center text-xs">71</td>
                                </tr>
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-4 py-3 font-semibold">Science</td>
                                    <td class="px-4 py-3 text-center text-xs">Ms. Wanjiru</td>
                                    <td class="px-4 py-3 text-center font-semibold">88</td>
                                    <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">A</span></td>
                                    <td class="px-4 py-3 text-center text-xs">79</td>
                                </tr>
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
                        <a href="#" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-center text-sm">View Attendance</a>
                        <a href="#" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-center text-sm">Download Report</a>
                        <a href="#" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 text-center text-sm">School News</a>
                        <a href="#" class="px-4 py-2 bg-orange-600 text-white rounded hover:bg-orange-700 text-center text-sm">Messages</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
