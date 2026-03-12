<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Teacher Dashboard - ' . (auth()->user()->name ?? 'Teacher')) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Profile Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-semibold">{{ auth()->user()->name }}</h3>
                        <p class="text-gray-600 dark:text-gray-400">TSC: {{ auth()->user()->tsc_number ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Appointed: {{ auth()->user()->appointment_date ? auth()->user()->appointment_date->format('d M Y') : 'N/A' }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded text-sm font-semibold">Active</span>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-blue-600">4</div>
                        <div class="text-gray-600 dark:text-gray-400">Classes Teaching</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-green-600">98%</div>
                        <div class="text-gray-600 dark:text-gray-400">Attendance (This Month)</div>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="px-4 py-5">
                        <div class="text-3xl font-bold text-purple-600">156</div>
                        <div class="text-gray-600 dark:text-gray-400">Total Students</div>
                    </div>
                </div>
            </div>

            <!-- Classes Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">My Classes</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">Form</th>
                                    <th class="px-4 py-2 text-center">Students</th>
                                    <th class="px-4 py-2 text-center">Subjects</th>
                                    <th class="px-4 py-2 text-center">Attendance</th>
                                    <th class="px-4 py-2 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-4 py-3 font-semibold">Form 1A</td>
                                    <td class="px-4 py-3 text-center">45</td>
                                    <td class="px-4 py-3 text-center">Math, Science</td>
                                    <td class="px-4 py-3 text-center"><span class="text-green-600">96%</span></td>
                                    <td class="px-4 py-3 text-center"><a href="#" class="text-blue-600 hover:text-blue-800 text-xs">View</a></td>
                                </tr>
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-4 py-3 font-semibold">Form 2B</td>
                                    <td class="px-4 py-3 text-center">42</td>
                                    <td class="px-4 py-3 text-center">English, Kiswahili</td>
                                    <td class="px-4 py-3 text-center"><span class="text-green-600">98%</span></td>
                                    <td class="px-4 py-3 text-center"><a href="#" class="text-blue-600 hover:text-blue-800 text-xs">View</a></td>
                                </tr>
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-4 py-3 font-semibold">Form 3C</td>
                                    <td class="px-4 py-3 text-center">39</td>
                                    <td class="px-4 py-3 text-center">History, Geography</td>
                                    <td class="px-4 py-3 text-center"><span class="text-yellow-600">87%</span></td>
                                    <td class="px-4 py-3 text-center"><a href="#" class="text-blue-600 hover:text-blue-800 text-xs">View</a></td>
                                </tr>
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-4 py-3 font-semibold">Form 4D</td>
                                    <td class="px-4 py-3 text-center">30</td>
                                    <td class="px-4 py-3 text-center">Mathematics</td>
                                    <td class="px-4 py-3 text-center"><span class="text-green-600">99%</span></td>
                                    <td class="px-4 py-3 text-center"><a href="#" class="text-blue-600 hover:text-blue-800 text-xs">View</a></td>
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
                        <a href="#" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-center text-sm">Mark Attendance</a>
                        <a href="#" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-center text-sm">Enter Grades</a>
                        <a href="#" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 text-center text-sm">Lesson Plan</a>
                        <a href="#" class="px-4 py-2 bg-orange-600 text-white rounded hover:bg-orange-700 text-center text-sm">Messages</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
