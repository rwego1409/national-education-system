<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Staff Management</h1>
                <p class="text-gray-600 mt-1">Manage all administrative staff in your jurisdiction</p>
            </div>
            @if(Auth::user()->hasAnyRole(['super_admin', 'aem', 'aet', 'aek']))
                <a href="{{ route('staff.create') }}" 
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                    <x-lucide-icon name="plus" size="20" />
                    <span>Add Staff</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Staff Table Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">All Staff Members</h2>
                    </div>

        <div class="p-6">
                    @if($staff->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Role</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Location</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                        <tbody class="divide-y divide-gray-100">
                                @foreach($staff as $member)
                                <tr class="hover:bg-teal-50/30 transition-colors">
                                    <td class="px-4 py-4 font-medium text-gray-900">{{ $member->name }}</td>
                                    <td class="px-4 py-4 text-gray-600">{{ $member->email }}</td>
                                    <td class="px-4 py-4">
                                        @php $role = $member->getRoleNames()->first() ?? 'N/A'; @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ ucfirst($role) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-600">
                                        @if($member->scope)
                                            {{ $member->scope->region?->name ?? '' }}
                                            {{ $member->scope->district?->name ? ' → ' . $member->scope->district->name : '' }}
                                            {{ $member->scope->ward?->name ? ' → ' . $member->scope->ward->name : '' }}
                                            {{ $member->scope->school?->name ? ' → ' . $member->scope->school->name : '' }}
                                        @else
                                            <span class="text-gray-400">Not assigned</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ 
                                            $member->status == 'active' ? 'bg-green-100 text-green-800' : 
                                            'bg-red-100 text-red-800' 
                                        }}">
                                            {{ ucfirst($member->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('staff.show', $member) }}" 
                                               class="p-2 text-teal-600 hover:bg-teal-50 rounded-lg transition-colors" 
                                               title="View staff details">
                                                <x-lucide-icon name="eye" size="18" />
                                            </a>
                                            @if(Auth::user()->hasAnyRole(['super_admin', 'aem', 'aet', 'aek']))
                                                <a href="{{ route('staff.edit', $member) }}" 
                                                   class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" 
                                                   title="Edit staff">
                                                    <x-lucide-icon name="edit" size="18" />
                                                </a>
                                            @endif
                                        </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                </div>

                        <div class="mt-6">
                            {{ $staff->links() }}
                        </div>
                    @else
                <div class="text-center py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <p class="text-gray-500 text-lg font-medium mb-2">No staff members found</p>
                    <p class="text-gray-400 text-sm mb-6">Get started by adding your first staff member</p>
                    @if(Auth::user()->hasAnyRole(['super_admin', 'aem', 'aet', 'aek']))
                        <a href="{{ route('staff.create') }}" 
                           class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                            <x-lucide-icon name="plus" size="20" />
                            <span>Add Staff</span>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
