<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Students Management</h1>
                <p class="text-gray-600 mt-1">Manage and track all students in your jurisdiction</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- Export Button -->
                <a href="{{ route('import-export.students.export', request()->query()) }}" 
                   class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg font-medium border border-gray-300 shadow-sm hover:shadow transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Export</span>
                </a>
                
                <!-- Import Button -->
                <a href="{{ route('import-export.show', 'students') }}" 
                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-medium shadow-sm hover:shadow transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    <span>Import</span>
                </a>
                
                <!-- Add Student Button -->
                <a href="{{ route('students.create') }}" 
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Add Student</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden mb-6" x-data="{ showFilters: {{ request()->hasAny(['school_id', 'gender', 'status', 'disability']) ? 'true' : 'false' }} }">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-gray-50/50">
            <button @click="showFilters = !showFilters" class="flex items-center justify-between w-full text-left">
                <div class="flex items-center gap-2">
                    <x-lucide-icon name="filter" size="18" class="text-gray-600" />
                    <h3 class="text-lg font-semibold text-gray-900">Filters</h3>
                    @if(request()->hasAny(['school_id', 'gender', 'status', 'disability']))
                        <span class="ml-2 px-2 py-1 bg-teal-100 text-teal-800 text-xs font-semibold rounded-full">Active</span>
                    @endif
                </div>
                <x-lucide-icon name="chevron-down" size="20" class="text-gray-400 transition-transform" x-bind:class="{ 'rotate-180': showFilters }" />
            </button>
        </div>
        
        <form method="GET" action="{{ route('students.index') }}" x-show="showFilters" class="p-6 bg-gray-50">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- School Filter -->
                <div>
                    <label for="school_id" class="block text-sm font-medium text-gray-700 mb-1">School</label>
                    <select name="school_id" id="school_id" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Schools</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" {{ request('school_id') == $school->id ? 'selected' : '' }}>
                                {{ $school->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Gender Filter -->
                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                    <select name="gender" id="gender" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Genders</option>
                        <option value="M" {{ request('gender') == 'M' ? 'selected' : '' }}>Male</option>
                        <option value="F" {{ request('gender') == 'F' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>Graduated</option>
                        <option value="transferred" {{ request('status') == 'transferred' ? 'selected' : '' }}>Transferred</option>
                    </select>
                </div>

                <!-- Special Needs / Disability Filter -->
                <div>
                    <label for="disability" class="block text-sm font-medium text-gray-700 mb-1">
                        <span class="flex items-center gap-1">
                            Special Needs
                            <x-lucide-icon name="heart" size="14" class="text-red-500" />
                        </span>
                    </label>
                    <select name="disability" id="disability" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Students</option>
                        <option value="has_disability" {{ request('disability') == 'has_disability' ? 'selected' : '' }}>With Special Needs</option>
                        <option value="no_disability" {{ request('disability') == 'no_disability' ? 'selected' : '' }}>Without Special Needs</option>
                    </select>
                </div>
            </div>

            <!-- Filter Actions -->
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="search" size="16" />
                    <span>Apply Filters</span>
                </button>
                <a href="{{ route('students.index') }}" class="inline-flex items-center gap-2 text-gray-700 hover:text-gray-900 px-4 py-2 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="x" size="16" />
                    <span>Clear Filters</span>
                </a>
                @if(request('disability') == 'has_disability')
                    <div class="ml-auto text-sm text-red-600 font-medium flex items-center gap-1">
                        <x-lucide-icon name="heart" size="16" />
                        <span>Showing students with special needs</span>
                    </div>
                @endif
            </div>
        </form>
    </div>

    <!-- Students Table Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">All Students</h2>
        </div>
        
        <div class="p-6">
            @if($students->count())
                <div class="overflow-x-auto">
                    <table id="studentsTable" class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Name</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Gender</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Age</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Form</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">School</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Disability</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider no-export no-filter">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($students as $student)
                                <tr class="hover:bg-teal-50/30 transition-colors">
                                    <td class="px-4 py-4 font-medium text-gray-900">{{ $student->name }}</td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $student->gender === 'M' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                            {{ $student->gender === 'M' ? '👨 Male' : '👩 Female' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center text-gray-600">{{ $student->dob ? \Carbon\Carbon::parse($student->dob)->age : 'N/A' }}</td>
                                    <td class="px-4 py-4 text-gray-600">{{ $student->form ?? 'N/A' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $student->scope?->school?->name ?? 'Unassigned' }}</td>
                                    <td class="px-4 py-4 text-center">
                                        @if($student->disability_type)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">{{ $student->disability_type }}</span>
                                        @else
                                            <span class="text-gray-400 text-xs">None</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ 
                                            $student->status === 'active' ? 'bg-green-100 text-green-800' : 
                                            ($student->status === 'graduated' ? 'bg-blue-100 text-blue-800' : 
                                            'bg-red-100 text-red-800') 
                                        }}">
                                            {{ ucfirst($student->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('students.show', $student) }}" 
                                               class="p-2 text-teal-600 hover:bg-teal-50 rounded-lg transition-colors" 
                                               title="View student details">
                                                <x-lucide-icon name="eye" size="18" />
                                            </a>
                                            <a href="{{ route('students.edit', $student) }}" 
                                               class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" 
                                               title="Edit student">
                                                <x-lucide-icon name="edit" size="18" />
                                            </a>
                                            <form method="POST" action="{{ route('students.destroy', $student) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" 
                                                        title="Delete student">
                                                    <x-lucide-icon name="trash-2" size="18" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                    </svg>
                    <p class="text-gray-500 text-lg font-medium mb-2">No students found</p>
                    <p class="text-gray-400 text-sm mb-6">Get started by adding your first student</p>
                    <a href="{{ route('students.create') }}" 
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                        <x-lucide-icon name="plus" size="20" />
                        <span>Add Student</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    @include('components.datatable-enhanced', [
        'id' => 'studentsTable',
        'exportTitle' => 'Students',
        'order' => [0, 'asc'],
        'searchPlaceholder' => 'Filter students...'
    ])
</x-app-layout>
