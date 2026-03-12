<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Ward Details</h1>
                <p class="text-gray-600 mt-1">View complete information about this ward</p>
            </div>
            <div class="flex items-center gap-3">
                @if(Auth::user()->hasAnyRole(['super_admin', 'aem', 'aet']))
                    <a href="{{ route('wards.edit', $ward) }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 text-white bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200">
                        <x-lucide-icon name="edit" size="18" />
                        <span>Edit</span>
                    </a>
                @endif
                <a href="{{ route('wards.index') }}" 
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
            <!-- Basic Information -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                    <h2 class="text-lg font-semibold text-gray-900">Basic Information</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Ward Name</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $ward->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Ward Code</dt>
                            <dd class="mt-1 text-lg font-mono text-gray-900">{{ $ward->code }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">District</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">
                                @if($ward->district)
                                    <a href="{{ route('districts.show', $ward->district) }}" class="text-teal-600 hover:text-teal-700">
                                        {{ $ward->district->name }}
                                    </a>
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Region</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">
                                @if($ward->district?->region)
                                    <a href="{{ route('regions.show', $ward->district->region) }}" class="text-teal-600 hover:text-teal-700">
                                        {{ $ward->district->region->name }}
                                    </a>
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Description</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $ward->description ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                    <h2 class="text-lg font-semibold text-gray-900">Ward Statistics</h2>
                </div>
                <div class="p-6">
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <div class="text-3xl font-bold text-blue-600 mb-1">{{ $ward->schools_count ?? 0 }}</div>
                        <div class="text-sm text-gray-600">Schools</div>
                    </div>
                </div>
            </div>

            <!-- Schools List -->
            @if($ward->schools && $ward->schools->count() > 0)
                <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                        <h2 class="text-lg font-semibold text-gray-900">Schools in this Ward</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($ward->schools as $school)
                                <a href="{{ route('schools.show', $school) }}" 
                                   class="p-4 bg-gray-50 hover:bg-teal-50 rounded-lg transition-colors border border-gray-200 hover:border-teal-300">
                                    <div class="font-semibold text-gray-900">{{ $school->name }}</div>
                                    <div class="text-sm text-gray-600 mt-1">{{ ucfirst($school->type) }} • {{ $school->code ?? 'N/A' }}</div>
                                </a>
                            @endforeach
                        </div>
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
                    @if(Auth::user()->hasAnyRole(['super_admin', 'aem', 'aet']))
                        <a href="{{ route('wards.edit', $ward) }}" 
                           class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white rounded-lg font-medium transition-all duration-200">
                            <x-lucide-icon name="edit" size="18" />
                            <span>Edit Ward</span>
                        </a>
                        <a href="{{ route('schools.create', ['ward_id' => $ward->id]) }}" 
                           class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white rounded-lg font-medium transition-all duration-200">
                            <x-lucide-icon name="plus" size="18" />
                            <span>Add School</span>
                        </a>
                    @endif
                    @if(Auth::user()->hasRole('super_admin'))
                        <form method="POST" action="{{ route('wards.destroy', $ward) }}" 
                              onsubmit="return confirm('Are you sure you want to delete this ward? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-all duration-200">
                                <x-lucide-icon name="trash-2" size="18" />
                                <span>Delete Ward</span>
                            </button>
                        </form>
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
                        <dd class="mt-1 text-sm text-gray-900">{{ $ward->created_at->format('M d, Y h:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $ward->updated_at->format('M d, Y h:i A') }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
