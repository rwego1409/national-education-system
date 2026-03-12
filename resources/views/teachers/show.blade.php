<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Teacher Details</h1>
                <p class="text-gray-600 mt-1">View complete information about this teacher</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('teachers.edit', $teacher) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 text-white bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200">
                    <x-lucide-icon name="edit" size="18" />
                    <span>Edit</span>
                </a>
                <a href="{{ route('teachers.index') }}" 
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
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $teacher->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $teacher->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">TSC Number</dt>
                            <dd class="mt-1 text-lg font-mono text-gray-900">{{ $teacher->tsc_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Check Number</dt>
                            <dd class="mt-1 text-lg font-mono text-gray-900">{{ $teacher->check_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $teacher->dob ? $teacher->dob->format('M d, Y') : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Age</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $teacher->dob ? $teacher->dob->age . ' years' : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Gender</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium {{ $teacher->gender === 'M' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                    {{ $teacher->gender === 'M' ? '👨 Male' : '👩 Female' }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Phone Number</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $teacher->phone ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">NIDA Number</dt>
                            <dd class="mt-1 text-lg font-mono text-gray-900">{{ $teacher->nida_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Disability</dt>
                            <dd class="mt-1">
                                @if($teacher->disability_type)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                        {{ $teacher->disability_type }}
                                    </span>
                                @else
                                    <span class="text-gray-400">None</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Professional Information -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                    <h2 class="text-lg font-semibold text-gray-900">Professional Information</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">School</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">
                                @if($school)
                                    <a href="{{ route('schools.show', $school) }}" class="text-teal-600 hover:text-teal-700">
                                        {{ $school->name }}
                                    </a>
                                @else
                                    <span class="text-gray-400">Unassigned</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium {{ 
                                    $teacher->status === 'active' ? 'bg-green-100 text-green-800' : 
                                    ($teacher->status === 'retired' ? 'bg-yellow-100 text-yellow-800' : 
                                    'bg-red-100 text-red-800') 
                                }}">
                                    {{ ucfirst($teacher->status) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Specialization</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $teacher->specialization ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Employment Type</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ ucfirst($teacher->employment_type ?? 'N/A') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Appointment Date</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $teacher->appointment_date ? $teacher->appointment_date->format('M d, Y') : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Expected Retirement</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $teacher->expected_retirement_date ? $teacher->expected_retirement_date->format('M d, Y') : 'N/A' }}</dd>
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
                    <a href="{{ route('teachers.edit', $teacher) }}" 
                       class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white rounded-lg font-medium transition-all duration-200">
                        <x-lucide-icon name="edit" size="18" />
                        <span>Edit Teacher</span>
                    </a>
                    <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this teacher? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-all duration-200">
                            <x-lucide-icon name="trash-2" size="18" />
                            <span>Delete Teacher</span>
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
                        <dd class="mt-1 text-sm text-gray-900">{{ $teacher->created_at->format('M d, Y h:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $teacher->updated_at->format('M d, Y h:i A') }}</dd>
                    </div>
                    @if($teacher->status_changed_at)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status Changed</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $teacher->status_changed_at->format('M d, Y h:i A') }}</dd>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
