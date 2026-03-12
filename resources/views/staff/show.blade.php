<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Staff Member Details</h1>
                <p class="text-gray-600 mt-1">View complete information about this staff member</p>
            </div>
            <div class="flex items-center gap-3">
                @if(Auth::user()->hasAnyRole(['super_admin', 'aem', 'aet', 'aek']))
                    <a href="{{ route('staff.edit', $member) }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 text-white bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200">
                        <x-lucide-icon name="edit" size="18" />
                        <span>Edit</span>
                    </a>
                @endif
                <a href="{{ route('staff.index') }}" 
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
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $member->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $member->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Phone Number</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $member->phone ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Role</dt>
                            <dd class="mt-1">
                                @php $role = $member->getRoleNames()->first() ?? 'No Role'; @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                    {{ ucfirst($role) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium {{ 
                                    $member->status == 'active' ? 'bg-green-100 text-green-800' : 
                                    'bg-red-100 text-red-800' 
                                }}">
                                    {{ ucfirst($member->status) }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Location Information -->
            @if($member->scope)
                <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                        <h2 class="text-lg font-semibold text-gray-900">Location Assignment</h2>
                    </div>
                    <div class="p-6">
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if($member->scope->region)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Region</dt>
                                    <dd class="mt-1 text-lg font-semibold text-gray-900">
                                        <a href="{{ route('regions.show', $member->scope->region) }}" class="text-teal-600 hover:text-teal-700">
                                            {{ $member->scope->region->name }}
                                        </a>
                                    </dd>
                                </div>
                            @endif
                            @if($member->scope->district)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">District</dt>
                                    <dd class="mt-1 text-lg font-semibold text-gray-900">
                                        <a href="{{ route('districts.show', $member->scope->district) }}" class="text-teal-600 hover:text-teal-700">
                                            {{ $member->scope->district->name }}
                                        </a>
                                    </dd>
                                </div>
                            @endif
                            @if($member->scope->ward)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Ward</dt>
                                    <dd class="mt-1 text-lg font-semibold text-gray-900">
                                        <a href="{{ route('wards.show', $member->scope->ward) }}" class="text-teal-600 hover:text-teal-700">
                                            {{ $member->scope->ward->name }}
                                        </a>
                                    </dd>
                                </div>
                            @endif
                            @if($member->scope->school)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">School</dt>
                                    <dd class="mt-1 text-lg font-semibold text-gray-900">
                                        <a href="{{ route('schools.show', $member->scope->school) }}" class="text-teal-600 hover:text-teal-700">
                                            {{ $member->scope->school->name }}
                                        </a>
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar Card -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                    <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                </div>
                <div class="p-6 space-y-3">
                    @if(Auth::user()->hasAnyRole(['super_admin', 'aem', 'aet', 'aek']))
                        <a href="{{ route('staff.edit', $member) }}" 
                           class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white rounded-lg font-medium transition-all duration-200">
                            <x-lucide-icon name="edit" size="18" />
                            <span>Edit Staff</span>
                        </a>
                    @endif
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
                        <dd class="mt-1 text-sm text-gray-900">{{ $member->created_at->format('M d, Y h:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $member->updated_at->format('M d, Y h:i A') }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
