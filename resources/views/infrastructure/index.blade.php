<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Infrastructure Management</h1>
                <p class="text-gray-600 mt-1">Track and manage all infrastructure items and assets</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- Export Excel Button -->
                <a href="{{ route('import-export.infrastructure.export', request()->query()) }}" 
                   class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg font-medium border border-gray-300 shadow-sm hover:shadow transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Export</span>
                </a>
                
                <!-- Import Button -->
                <a href="{{ route('import-export.show', 'infrastructure') }}" 
                   class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-medium shadow-sm hover:shadow transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    <span>Import</span>
                </a>
                
                <!-- Export PDF Button -->
                <a href="{{ route('reports.infrastructure.pdf', request()->query()) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 text-white bg-red-600 hover:bg-red-700 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="file-text" size="18" />
                    <span>PDF</span>
                </a>
                
                <!-- Add Item Button -->
                <a href="{{ route('infrastructure.create') }}" 
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Add Item</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden mb-6" x-data="{ showFilters: {{ request()->hasAny(['school_id', 'category', 'condition', 'status', 'region_id', 'district_id', 'ward_id']) ? 'true' : 'false' }} }">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-gray-50/50">
            <button @click="showFilters = !showFilters" class="flex items-center justify-between w-full text-left">
                <div class="flex items-center gap-2">
                    <x-lucide-icon name="filter" size="18" class="text-gray-600" />
                    <h3 class="text-lg font-semibold text-gray-900">Filters</h3>
                    @if(request()->hasAny(['school_id', 'category', 'condition', 'status', 'region_id', 'district_id', 'ward_id']))
                        <span class="ml-2 px-2 py-1 bg-teal-100 text-teal-800 text-xs font-semibold rounded-full">Active</span>
                    @endif
                </div>
                <x-lucide-icon name="chevron-down" size="20" class="text-gray-400 transition-transform" x-bind:class="{ 'rotate-180': showFilters }" />
            </button>
        </div>
        
        <form method="GET" action="{{ route('infrastructure.index') }}" x-show="showFilters" class="p-6 bg-gray-50">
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

                <!-- Category Filter -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Infrastructure Type</label>
                    <select name="category" id="category" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Types</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Condition Filter -->
                <div>
                    <label for="condition" class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                    <select name="condition" id="condition" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Conditions</option>
                        <option value="new" {{ request('condition') == 'new' ? 'selected' : '' }}>New</option>
                        <option value="good" {{ request('condition') == 'good' ? 'selected' : '' }}>Good</option>
                        <option value="fair" {{ request('condition') == 'fair' ? 'selected' : '' }}>Fair</option>
                        <option value="poor" {{ request('condition') == 'poor' ? 'selected' : '' }}>Poor</option>
                        <option value="condemned" {{ request('condition') == 'condemned' ? 'selected' : '' }}>Condemned</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="under_repair" {{ request('status') == 'under_repair' ? 'selected' : '' }}>Under Repair</option>
                        <option value="condemned" {{ request('status') == 'condemned' ? 'selected' : '' }}>Condemned</option>
                        <option value="decommissioned" {{ request('status') == 'decommissioned' ? 'selected' : '' }}>Decommissioned</option>
                    </select>
                </div>

                <!-- Region Filter -->
                @if($regions->count() > 0)
                <div>
                    <label for="region_id" class="block text-sm font-medium text-gray-700 mb-1">Region</label>
                    <select name="region_id" id="region_id" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Regions</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}" {{ request('region_id') == $region->id ? 'selected' : '' }}>
                                {{ $region->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- District Filter -->
                @if($districts->count() > 0)
                <div>
                    <label for="district_id" class="block text-sm font-medium text-gray-700 mb-1">District</label>
                    <select name="district_id" id="district_id" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Districts</option>
                        @foreach($districts as $district)
                            <option value="{{ $district->id }}" {{ request('district_id') == $district->id ? 'selected' : '' }}>
                                {{ $district->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- Ward Filter -->
                @if($wards->count() > 0)
                <div>
                    <label for="ward_id" class="block text-sm font-medium text-gray-700 mb-1">Ward</label>
                    <select name="ward_id" id="ward_id" class="w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">
                        <option value="">All Wards</option>
                        @foreach($wards as $ward)
                            <option value="{{ $ward->id }}" {{ request('ward_id') == $ward->id ? 'selected' : '' }}>
                                {{ $ward->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>

            <!-- Filter Actions -->
            <div class="flex items-center gap-3 mt-4">
                <button type="submit" class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="search" size="16" />
                    <span>Apply Filters</span>
                </button>
                <a href="{{ route('infrastructure.index') }}" class="inline-flex items-center gap-2 text-gray-700 hover:text-gray-900 px-4 py-2 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="x" size="16" />
                    <span>Clear Filters</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Infrastructure Table Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">All Infrastructure Items</h2>
        </div>
        
        <div class="p-6">
            @if($infrastructure->count())
                <div class="overflow-x-auto">
                    <table id="infrastructureTable" class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Item Code</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">School</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Quantity</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Condition</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider no-export no-filter">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($infrastructure as $item)
                                <tr class="hover:bg-teal-50/30 transition-colors">
                                    <td class="px-4 py-4 font-mono text-xs text-gray-900">{{ $item->item_code }}</td>
                                    <td class="px-4 py-4 font-medium text-gray-900">{{ $item->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-4 text-gray-600">{{ ucfirst($item->category) }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">{{ $item->school->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-4 text-center text-gray-600">{{ $item->quantity }}</td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ 
                                            $item->condition === 'new' ? 'bg-blue-100 text-blue-800' :
                                            ($item->condition === 'good' ? 'bg-green-100 text-green-800' :
                                            ($item->condition === 'fair' ? 'bg-yellow-100 text-yellow-800' :
                                            'bg-red-100 text-red-800')) 
                                        }}">
                                            {{ ucfirst($item->condition) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ 
                                            $item->status === 'active' ? 'bg-green-100 text-green-800' :
                                            ($item->status === 'under_repair' ? 'bg-yellow-100 text-yellow-800' :
                                            ($item->status === 'condemned' ? 'bg-red-100 text-red-800' :
                                            'bg-gray-100 text-gray-700')) 
                                        }}">
                                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('infrastructure.show', $item) }}" 
                                               class="p-2 text-teal-600 hover:bg-teal-50 rounded-lg transition-colors" 
                                               title="View infrastructure details">
                                                <x-lucide-icon name="eye" size="18" />
                                            </a>
                                            <a href="{{ route('infrastructure.edit', $item) }}" 
                                               class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" 
                                               title="Edit infrastructure">
                                                <x-lucide-icon name="edit" size="18" />
                                            </a>
                                            <form method="POST" action="{{ route('infrastructure.destroy', $item) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" 
                                                        title="Delete infrastructure">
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <p class="text-gray-500 text-lg font-medium mb-2">No infrastructure items found</p>
                    <p class="text-gray-400 text-sm mb-6">Get started by adding your first infrastructure item</p>
                    <a href="{{ route('infrastructure.create') }}" 
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                        <x-lucide-icon name="plus" size="20" />
                        <span>Add Item</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    @include('components.datatable-enhanced', [
        'id' => 'infrastructureTable',
        'exportTitle' => 'Infrastructure',
        'order' => [0, 'asc'],
        'searchPlaceholder' => 'Filter infrastructure...'
    ])
</x-app-layout>
