<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Infrastructure Item Details</h1>
                <p class="text-gray-600 mt-1">View complete information about this infrastructure item</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('infrastructure.edit', $item) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 text-white bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200">
                    <x-lucide-icon name="edit" size="18" />
                    <span>Edit</span>
                </a>
                <a href="{{ route('infrastructure.index') }}" 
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
                            <dt class="text-sm font-medium text-gray-500">Item Code</dt>
                            <dd class="mt-1 text-lg font-mono font-semibold text-gray-900">{{ $item->item_code }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Item Name</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $item->name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Category</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ ucfirst($item->category) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Sub Category</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $item->sub_category ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Quantity</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $item->quantity }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Capacity</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $item->capacity ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">School</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">
                                @if($item->school)
                                    <a href="{{ route('schools.show', $item->school) }}" class="text-teal-600 hover:text-teal-700">
                                        {{ $item->school->name }}
                                    </a>
                                @else
                                    <span class="text-gray-400">Not assigned to a school</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Year Built</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $item->year_built ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Status Information -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                    <h2 class="text-lg font-semibold text-gray-900">Status Information</h2>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Condition</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium {{ 
                                    $item->condition === 'new' ? 'bg-blue-100 text-blue-800' :
                                    ($item->condition === 'good' ? 'bg-green-100 text-green-800' :
                                    ($item->condition === 'fair' ? 'bg-yellow-100 text-yellow-800' :
                                    ($item->condition === 'poor' ? 'bg-orange-100 text-orange-800' :
                                    'bg-red-100 text-red-800'))) 
                                }}">
                                    {{ ucfirst($item->condition) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-sm font-medium {{ 
                                    $item->status === 'active' ? 'bg-green-100 text-green-800' :
                                    ($item->status === 'under_repair' ? 'bg-yellow-100 text-yellow-800' :
                                    ($item->status === 'condemned' ? 'bg-red-100 text-red-800' :
                                    'bg-gray-100 text-gray-700')) 
                                }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Inspection</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $item->last_inspection_at ? $item->last_inspection_at->format('M d, Y') : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Next Maintenance Due</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $item->next_maintenance_due ? $item->next_maintenance_due->format('M d, Y') : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Estimated Value</dt>
                            <dd class="mt-1 text-lg text-gray-900">{{ $item->estimated_value ? number_format($item->estimated_value, 2) . ' TZS' : 'N/A' }}</dd>
                        </div>
                        @if($item->latitude && $item->longitude)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">GPS Location</dt>
                                <dd class="mt-1 text-lg text-gray-900">{{ $item->latitude }}, {{ $item->longitude }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>

            @if($item->notes)
                <!-- Notes -->
                <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
                        <h2 class="text-lg font-semibold text-gray-900">Notes</h2>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $item->notes }}</p>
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
                    <a href="{{ route('infrastructure.edit', $item) }}" 
                       class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white rounded-lg font-medium transition-all duration-200">
                        <x-lucide-icon name="edit" size="18" />
                        <span>Edit Item</span>
                    </a>
                    <form method="POST" action="{{ route('infrastructure.destroy', $item) }}" 
                          onsubmit="return confirm('Are you sure you want to delete this infrastructure item? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-all duration-200">
                            <x-lucide-icon name="trash-2" size="18" />
                            <span>Delete Item</span>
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
                        <dd class="mt-1 text-sm text-gray-900">{{ $item->created_at->format('M d, Y h:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $item->updated_at->format('M d, Y h:i A') }}</dd>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assets Located in This Infrastructure -->
        @if($item->assets && $item->assets->count() > 0)
            <div class="mt-8">
                <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-purple-50/50 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <x-lucide-icon name="package" size="20" class="text-purple-600" />
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Assets & Equipment</h2>
                                <p class="text-sm text-gray-600">{{ $item->assets->count() }} {{ Str::plural('item', $item->assets->count()) }} located in this infrastructure</p>
                            </div>
                        </div>
                        <a href="{{ route('assets.index') }}?infrastructure_id={{ $item->id }}" class="text-purple-600 hover:text-purple-700 text-sm font-medium">
                            View All →
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Asset Code</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Name</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Category</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Quantity</th>
                                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Condition</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($item->assets as $asset)
                                    <tr class="hover:bg-purple-50/30 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap font-mono font-semibold text-purple-700">
                                            {{ $asset->asset_code }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900">{{ $asset->name }}</div>
                                            @if($asset->brand || $asset->model)
                                                <div class="text-xs text-gray-500">{{ $asset->brand }} {{ $asset->model }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $asset->category }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center font-semibold text-gray-900">{{ $asset->quantity }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                {{ $asset->condition == 'new' || $asset->condition == 'excellent' ? 'bg-green-100 text-green-800' : 
                                                   ($asset->condition == 'good' ? 'bg-blue-100 text-blue-800' : 
                                                   ($asset->condition == 'fair' ? 'bg-yellow-100 text-yellow-800' : 
                                                   ($asset->condition == 'poor' ? 'bg-orange-100 text-orange-800' : 'bg-red-100 text-red-800'))) }}">
                                                {{ ucfirst($asset->condition) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('assets.show', $asset) }}" class="text-purple-600 hover:text-purple-900">
                                                View Details →
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
