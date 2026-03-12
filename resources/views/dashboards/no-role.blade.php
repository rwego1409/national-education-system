<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Access Configuration Needed') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-yellow-50 dark:bg-yellow-900 border-l-4 border-yellow-400">
                    <h3 class="text-lg font-semibold text-yellow-800 dark:text-yellow-200">Account Not Configured</h3>
                    <p class="mt-2 text-yellow-700 dark:text-yellow-300">
                        Your account does not have a role assigned yet. 
                    </p>
                    <div class="mt-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <strong>Email:</strong> {{ auth()->user()->email }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                            <strong>Current Role:</strong> <span class="text-red-600">None</span>
                        </p>
                    </div>
                    <p class="mt-4 text-sm text-yellow-700 dark:text-yellow-300">
                        Please contact your system administrator to assign a role to your account. 
                        Available roles are:
                    </p>
                    <ul class="mt-3 list-disc list-inside text-sm text-yellow-700 dark:text-yellow-300 space-y-1">
                        <li><strong>Super Admin</strong> — Full system access</li>
                        <li><strong>AEM</strong> — Regional Education Officer</li>
                        <li><strong>AET</strong> — District Education Officer</li>
                        <li><strong>AEK</strong> — Ward Education Officer</li>
                        <li><strong>Headteacher</strong> — School administrator</li>
                        <li><strong>Teacher</strong> — Classroom educator</li>
                        <li><strong>Student</strong> — Student account</li>
                    </ul>
                    <div class="mt-6 flex gap-4">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
