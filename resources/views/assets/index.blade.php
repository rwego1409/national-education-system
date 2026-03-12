<x-app-layout>
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-purple-50/50">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Assets & Equipment Inventory</h2>
                        <p class="mt-1 text-sm text-gray-600">Manage movable assets, equipment, and resources</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <!-- Export Button -->
                        <a href="{{ route('import-export.assets.export', request()->query()) }}" 
                           class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg font-medium border border-gray-300 shadow-sm hover:shadow transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span>Export</span>
                        </a>
                        
                        <!-- Import Button -->
                        <a href="{{ route('import-export.show', 'assets') }}" 
                           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-medium shadow-sm hover:shadow transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <span>Import</span>
                        </a>
                        
                        <!-- Add New Asset Button -->
                        <a href="{{ route('assets.create') }}" 
                           class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Add New Asset</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden" x-data="{ showFilters: {{ request()->hasAny(['school_id', 'category', 'condition', 'status', 'region_id', 'district_id', 'ward_id']) ? 'true' : 'false' }} }">
            <button @click="showFilters = !showFilters" class="w-full flex items-center justify-between px-6 py-4 text-left bg-gradient-to-r from-purple-50 to-purple-50/50 hover:from-purple-100 hover:to-purple-100/50 transition-colors duration-200">
                <div class="flex items-center gap-3">
                    <x-lucide-icon name="filter" size="20" class="text-purple-600" />
                    <h3 class="text-lg font-semibold text-gray-900">Filters</h3>
                    @if(request()->hasAny(['school_id', 'category', 'condition', 'status', 'region_id', 'district_id', 'ward_id']))
                        <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-semibold rounded-full">Active</span>
                    @endif
                </div>
                <x-lucide-icon name="chevron-down" size="20" class="text-gray-400 transition-transform" x-bind:class="{ 'rotate-180': showFilters }" />
            </button>
            
            <form method="GET" action="{{ route('assets.index') }}" x-show="showFilters" class="p-6 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- School Filter -->
                    <div>
                        <label for="school_id" class="block text-sm font-medium text-gray-700 mb-1">School</label>
                        <select name="school_id" id="school_id" class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                            <option value="">All Schools</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ request('school_id') == $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category" id="category" class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>{{ Str::title($category) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Condition Filter -->
                    <div>
                        <label for="condition" class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                        <select name="condition" id="condition" class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                            <option value="">All Conditions</option>
                            @foreach($conditions as $condition)
                                <option value="{{ $condition }}" {{ request('condition') == $condition ? 'selected' : '' }}>{{ Str::title($condition) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status" class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                            <option value="">All Statuses</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ Str::title(str_replace('_', ' ', $status)) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Region Filter -->
                    <div>
                        <label for="region_id" class="block text-sm font-medium text-gray-700 mb-1">Region</label>
                        <select name="region_id" id="region_id" class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                            <option value="">All Regions</option>
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}" {{ request('region_id') == $region->id ? 'selected' : '' }}>{{ $region->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- District Filter -->
                    <div>
                        <label for="district_id" class="block text-sm font-medium text-gray-700 mb-1">District</label>
                        <select name="district_id" id="district_id" class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                            <option value="">All Districts</option>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}" {{ request('district_id') == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Ward Filter -->
                    <div>
                        <label for="ward_id" class="block text-sm font-medium text-gray-700 mb-1">Ward</label>
                        <select name="ward_id" id="ward_id" class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                            <option value="">All Wards</option>
                            @foreach($wards as $ward)
                                <option value="{{ $ward->id }}" {{ request('ward_id') == $ward->id ? 'selected' : '' }}>{{ $ward->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 mt-6">
                    <a href="{{ route('assets.index') }}" class="px-4 py-2 text-gray-700 bg-gray-200 hover:bg-gray-300 rounded-lg font-medium transition-colors">
                        Clear Filters
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        <x-lucide-icon name="search" size="16" />
                        <span>Apply Filters</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Assets Table -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-purple-50 to-purple-50/50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Asset Code</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Category</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">School</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Condition</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($assets as $asset)
                            <tr class="hover:bg-purple-50/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-mono font-semibold text-purple-700">{{ $asset->asset_code }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900">{{ $asset->name }}</div>
                                    @if($asset->brand || $asset->model)
                                        <div class="text-xs text-gray-500">{{ $asset->brand }} {{ $asset->model }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        {{ Str::title($asset->category) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $asset->school?->name ?? 'Unassigned' }}</div>
                                    <div class="text-xs text-gray-500">{{ $asset->ward?->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $asset->quantity }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $conditionColors = [
                                            'new' => 'bg-green-100 text-green-800',
                                            'excellent' => 'bg-green-100 text-green-800',
                                            'good' => 'bg-blue-100 text-blue-800',
                                            'fair' => 'bg-yellow-100 text-yellow-800',
                                            'poor' => 'bg-orange-100 text-orange-800',
                                            'broken' => 'bg-red-100 text-red-800',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $conditionColors[$asset->condition] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ Str::title($asset->condition) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'in_use' => 'bg-green-100 text-green-800',
                                            'available' => 'bg-blue-100 text-blue-800',
                                            'under_repair' => 'bg-yellow-100 text-yellow-800',
                                            'condemned' => 'bg-red-100 text-red-800',
                                            'lost' => 'bg-red-100 text-red-800',
                                            'disposed' => 'bg-gray-100 text-gray-800',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$asset->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ Str::title(str_replace('_', ' ', $asset->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    <a href="{{ route('assets.show', $asset) }}" 
                                       class="inline-flex items-center text-purple-600 hover:text-purple-900"
                                       title="View Details">
                                        <x-lucide-icon name="eye" size="16" />
                                    </a>
                                    @can('update', $asset)
                                        <a href="{{ route('assets.edit', $asset) }}" 
                                           class="inline-flex items-center text-blue-600 hover:text-blue-900"
                                           title="Edit">
                                            <x-lucide-icon name="pencil" size="16" />
                                        </a>
                                    @endcan
                                    @can('delete', $asset)
                                        <form action="{{ route('assets.destroy', $asset) }}" method="POST" class="inline-block"
                                              onsubmit="return confirm('Are you sure you want to delete this asset?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center text-red-600 hover:text-red-900" title="Delete">
                                                <x-lucide-icon name="trash-2" size="16" />
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <x-lucide-icon name="package-x" size="48" class="text-gray-300 mb-3" />
                                        <p class="text-gray-500 text-lg font-medium">No assets found</p>
                                        <p class="text-gray-400 text-sm mt-1">Try adjusting your filters or add a new asset</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($assets->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $assets->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

