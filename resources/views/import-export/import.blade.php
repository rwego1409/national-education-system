<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Import {{ ucfirst($entity) }}</h1>
            <p class="text-gray-600 mt-2">Upload an Excel or CSV file to bulk import {{ $entity }} data</p>
        </div>

        <!-- Entity Selector -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Select Data Type</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                @can('viewAny', App\Models\User::class)
                <a href="{{ route('import-export.show', 'users') }}" 
                   class="flex flex-col items-center justify-center p-4 rounded-lg border-2 transition-all {{ $entity === 'users' ? 'border-blue-600 bg-blue-50' : 'border-gray-200 hover:border-blue-300' }}">
                    <svg class="w-8 h-8 {{ $entity === 'users' ? 'text-blue-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span class="mt-2 text-sm font-medium">Users</span>
                </a>
                @endcan

                @can('viewAny', App\Models\School::class)
                <a href="{{ route('import-export.show', 'schools') }}" 
                   class="flex flex-col items-center justify-center p-4 rounded-lg border-2 transition-all {{ $entity === 'schools' ? 'border-teal-600 bg-teal-50' : 'border-gray-200 hover:border-teal-300' }}">
                    <svg class="w-8 h-8 {{ $entity === 'schools' ? 'text-teal-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span class="mt-2 text-sm font-medium">Schools</span>
                </a>
                @endcan

                @if(auth()->user()->hasAnyRole(['super_admin', 'aem', 'aet', 'aek', 'headteacher']))
                <a href="{{ route('import-export.show', 'teachers') }}" 
                   class="flex flex-col items-center justify-center p-4 rounded-lg border-2 transition-all {{ $entity === 'teachers' ? 'border-indigo-600 bg-indigo-50' : 'border-gray-200 hover:border-indigo-300' }}">
                    <svg class="w-8 h-8 {{ $entity === 'teachers' ? 'text-indigo-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="mt-2 text-sm font-medium">Teachers</span>
                </a>
                @endif

                @if(auth()->user()->hasAnyRole(['super_admin', 'aem', 'aet', 'aek', 'headteacher', 'teacher']))
                <a href="{{ route('import-export.show', 'students') }}" 
                   class="flex flex-col items-center justify-center p-4 rounded-lg border-2 transition-all {{ $entity === 'students' ? 'border-purple-600 bg-purple-50' : 'border-gray-200 hover:border-purple-300' }}">
                    <svg class="w-8 h-8 {{ $entity === 'students' ? 'text-purple-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <span class="mt-2 text-sm font-medium">Students</span>
                </a>
                @endif

                @if(auth()->user()->hasAnyRole(['super_admin', 'aem', 'aet', 'aek', 'headteacher']))
                <a href="{{ route('import-export.show', 'infrastructure') }}" 
                   class="flex flex-col items-center justify-center p-4 rounded-lg border-2 transition-all {{ $entity === 'infrastructure' ? 'border-amber-600 bg-amber-50' : 'border-gray-200 hover:border-amber-300' }}">
                    <svg class="w-8 h-8 {{ $entity === 'infrastructure' ? 'text-amber-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span class="mt-2 text-sm font-medium">Infrastructure</span>
                </a>

                <a href="{{ route('import-export.show', 'assets') }}" 
                   class="flex flex-col items-center justify-center p-4 rounded-lg border-2 transition-all {{ $entity === 'assets' ? 'border-green-600 bg-green-50' : 'border-gray-200 hover:border-green-300' }}">
                    <svg class="w-8 h-8 {{ $entity === 'assets' ? 'text-green-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <span class="mt-2 text-sm font-medium">Assets</span>
                </a>
                @endif
            </div>
        </div>

        <!-- Instructions & Upload -->
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Instructions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Instructions
                </h3>
                <ol class="space-y-3 text-sm text-gray-700">
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center font-semibold">1</span>
                        <span>Download the template file for {{ $entity }} below</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center font-semibold">2</span>
                        <span>Fill in your data following the column headers</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center font-semibold">3</span>
                        <span>Save as Excel (.xlsx) or CSV format</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center font-semibold">4</span>
                        <span>Upload the file using the form</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-6 h-6 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center font-semibold">5</span>
                        <span>Review import results and fix any errors</span>
                    </li>
                </ol>

                @if(in_array($entity, ['users', 'schools']))
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <a href="{{ route('import-export.' . $entity . '.template') }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download {{ ucfirst($entity) }} Template
                    </a>
                </div>
                @endif
            </div>

            <!-- Upload Form -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    Upload File
                </h3>

                @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-sm text-green-800 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
                @endif

                @if(session('warning'))
                <div class="mb-4 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div class="flex-1">
                            <p class="text-sm text-amber-800 font-medium mb-2">{{ session('warning') }}</p>
                            @if(session('import_errors'))
                            <details class="text-xs text-amber-700">
                                <summary class="cursor-pointer font-semibold">View errors ({{ count(session('import_errors')) }})</summary>
                                <ul class="mt-2 space-y-1 max-h-40 overflow-y-auto">
                                    @foreach(session('import_errors') as $error)
                                    <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </details>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-sm text-red-800 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
                @endif

                <form action="{{ route('import-export.' . $entity . '.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-teal-400 transition-colors">
                        <input type="file" name="file" id="file-upload" accept=".xlsx,.xls,.csv" required
                               class="hidden" onchange="updateFileName(this)">
                        <label for="file-upload" class="cursor-pointer">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                <div>
                                    <span class="text-sm font-medium text-teal-600">Click to upload</span>
                                    <span class="text-sm text-gray-500"> or drag and drop</span>
                                </div>
                                <p class="text-xs text-gray-500">Excel (.xlsx, .xls) or CSV files (Max 10MB)</p>
                            </div>
                        </label>
                        <p id="file-name" class="mt-2 text-sm text-gray-700 font-medium hidden"></p>
                    </div>

                    @error('file')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <button type="submit" 
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-700 text-white rounded-lg font-semibold hover:from-teal-700 hover:to-teal-800 transition-all shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                        </svg>
                        Import {{ ucfirst($entity) }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateFileName(input) {
            const fileName = document.getElementById('file-name');
            if (input.files && input.files[0]) {
                fileName.textContent = '📄 ' + input.files[0].name;
                fileName.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>

