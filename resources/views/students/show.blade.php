<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Student Details</h1>
                <p class="text-gray-600 mt-1">View complete information about this student</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('students.edit', $student) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 text-white bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200">
                    <x-lucide-icon name="edit" size="18" />
                    <span>Edit</span>
                </a>
                <a href="{{ route('students.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="arrow-left" size="18" />
                    <span>Back to List</span>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information Card -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                    <h2 class="text-lg font-semibold text-gray-900">Personal Information</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $student->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $student->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $student->dob ? $student->dob->format('M d, Y') : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Age</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $student->dob ? $student->dob->age . ' years' : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Gender</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium {{ $student->gender === 'M' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                    {{ $student->gender === 'M' ? '👨 Male' : '👩 Female' }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Phone Number</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $student->phone ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">NIDA Number</dt>
                            <dd class="mt-1 text-lg font-mono text-gray-900">{{ $student->nida_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Disability</dt>
                            <dd class="mt-1">
                                @if($student->disability_type)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                        {{ $student->disability_type }}
                                    </span>
                                @else
                                    <span class="text-gray-400">None</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                    <h2 class="text-lg font-semibold text-gray-900">Academic Information</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">School</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">
                                @if($student->school_id)
                                    @php $school = \App\Models\School::find($student->school_id); @endphp
                                    @if($school)
                                        <a href="{{ route('schools.show', $school) }}" class="text-teal-600 hover:text-teal-700">
                                            {{ $school->name }}
                                        </a>
                                    @else
                                        <span class="text-gray-400">School not found</span>
                                    @endif
                                @else
                                    <span class="text-gray-400">Unassigned</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium {{ 
                                    $student->status === 'active' ? 'bg-green-100 text-green-800' : 
                                    ($student->status === 'graduated' ? 'bg-blue-100 text-blue-800' : 
                                    'bg-red-100 text-red-800') 
                                }}">
                                    {{ ucfirst($student->status) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Form/Class</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $student->form ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Admission Number</dt>
                            <dd class="mt-1 text-lg font-mono text-gray-900">{{ $student->admission_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Admission Date</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $student->admission_date ? $student->admission_date->format('M d, Y') : 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Sidebar Card -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                    <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('students.edit', $student) }}" 
                       class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white rounded-lg font-medium transition-all duration-200">
                        <x-lucide-icon name="edit" size="18" />
                        <span>Edit Student</span>
                    </a>
                    <form method="POST" action="{{ route('students.destroy', $student) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-all duration-200">
                            <x-lucide-icon name="trash-2" size="18" />
                            <span>Delete Student</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Account Information -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                    <h2 class="text-lg font-semibold text-gray-900">Account Information</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Created At</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $student->created_at->format('M d, Y h:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $student->updated_at->format('M d, Y h:i A') }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
