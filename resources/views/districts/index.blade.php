<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Districts Management</h1>
                <p class="text-gray-600 mt-1">Manage all districts in your jurisdiction</p>
            </div>
            @if(Auth::user()->hasAnyRole(['super_admin', 'aem']))
                <a href="{{ route('districts.create') }}" 
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                    <x-lucide-icon name="plus" size="20" />
                    <span>Add District</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Districts Table Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">All Districts</h2>
        </div>
        
        <div class="p-6">
            @if($districts->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Code</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Region</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Wards</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Schools</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($districts as $district)
                                <tr class="hover:bg-teal-50/30 transition-colors">
                                    <td class="px-4 py-4 font-medium text-gray-900">{{ $district->name }}</td>
                                    <td class="px-4 py-4 font-mono text-xs text-gray-600">{{ $district->code }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">
                                        @if($district->region)
                                            <a href="{{ route('regions.show', $district->region) }}" class="text-teal-600 hover:text-teal-700">
                                                {{ $district->region->name }}
                                            </a>
                                        @else
                                            <span class="text-gray-400">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center text-gray-600">{{ $district->wards_count ?? 0 }}</td>
                                    <td class="px-4 py-4 text-center text-gray-600">{{ $district->schools_count ?? 0 }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('districts.show', $district) }}" 
                                               class="p-2 text-teal-600 hover:bg-teal-50 rounded-lg transition-colors" 
                                               title="View district details">
                                                <x-lucide-icon name="eye" size="18" />
                                            </a>
                                            @if(Auth::user()->hasAnyRole(['super_admin', 'aem']))
                                                <a href="{{ route('districts.edit', $district) }}" 
                                                   class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" 
                                                   title="Edit district">
                                                    <x-lucide-icon name="edit" size="18" />
                                                </a>
                                                @if(Auth::user()->hasRole('super_admin'))
                                                    <form method="POST" action="{{ route('districts.destroy', $district) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this district?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" 
                                                                title="Delete district">
                                                            <x-lucide-icon name="trash-2" size="18" />
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $districts->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-gray-500 text-lg font-medium mb-2">No districts found</p>
                    <p class="text-gray-400 text-sm mb-6">Get started by adding your first district</p>
                    @if(Auth::user()->hasAnyRole(['super_admin', 'aem']))
                        <a href="{{ route('districts.create') }}" 
                           class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                            <x-lucide-icon name="plus" size="20" />
                            <span>Add District</span>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
