<x-app-layout>
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-purple-50/50">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="text-2xl font-bold text-gray-900">{{ $asset->name }}</h2>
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
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$asset->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ Str::title(str_replace('_', ' ', $asset->status)) }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-gray-600">Asset Code: <span class="font-mono font-semibold text-purple-700">{{ $asset->asset_code }}</span></p>
                    </div>
                    <div class="flex items-center gap-3">
                        @can('update', $asset)
                            <a href="{{ route('assets.edit', $asset) }}" 
                               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                <x-lucide-icon name="pencil" size="16" />
                                <span>Edit</span>
                            </a>
                        @endcan
                        <a href="{{ route('assets.index') }}" 
                           class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                            <x-lucide-icon name="arrow-left" size="20" />
                            <span>Back to Assets</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Main Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                    </div>
                    <div class="p-6">
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Category</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ Str::title($asset->category) }}</dd>
                            </div>

                            @if($asset->sub_category)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Sub-Category</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ Str::title($asset->sub_category) }}</dd>
                                </div>
                            @endif

                            @if($asset->brand)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Brand</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $asset->brand }}</dd>
                                </div>
                            @endif

                            @if($asset->model)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Model</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $asset->model }}</dd>
                                </div>
                            @endif

                            @if($asset->serial_number)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Serial Number</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $asset->serial_number }}</dd>
                                </div>
                            @endif

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Condition</dt>
                                <dd class="mt-1">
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
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Quantity</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $asset->quantity }}</dd>
                            </div>
                        </dl>

                        @if($asset->notes)
                            <div class="mt-6 pt-6 border-t border-gray-200">
                                <dt class="text-sm font-medium text-gray-500 mb-2">Notes</dt>
                                <dd class="text-sm text-gray-900 bg-gray-50 p-4 rounded-lg">{{ $asset->notes }}</dd>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Financial Information -->
                <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900">Financial Information</h3>
                    </div>
                    <div class="p-6">
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                            @if($asset->unit_value)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Unit Value</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-semibold">TZS {{ number_format($asset->unit_value, 2) }}</dd>
                                </div>
                            @endif

                            @if($asset->total_value)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Total Value</dt>
                                    <dd class="mt-1 text-lg text-purple-700 font-bold">TZS {{ number_format($asset->total_value, 2) }}</dd>
                                </div>
                            @endif

                            @if($asset->purchase_date)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Purchase Date</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $asset->purchase_date->format('F j, Y') }}</dd>
                                </div>
                            @endif

                            @if($asset->warranty_expiry)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Warranty Expiry</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $asset->warranty_expiry->format('F j, Y') }}
                                        @if($asset->warranty_expiry->isPast())
                                            <span class="ml-2 text-xs text-red-600 font-medium">(Expired)</span>
                                        @else
                                            <span class="ml-2 text-xs text-green-600 font-medium">(Active)</span>
                                        @endif
                                    </dd>
                                </div>
                            @endif

                            @if($asset->supplier)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Supplier</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $asset->supplier }}</dd>
                                </div>
                            @endif

                            @if($asset->invoice_number)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Invoice Number</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $asset->invoice_number }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Right Column - Location & Assignment -->
            <div class="space-y-6">
                <!-- Location -->
                <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900">Location</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex items-start gap-3">
                            <x-lucide-icon name="school" size="18" class="text-purple-600 mt-0.5" />
                            <div>
                                <p class="text-xs text-gray-500">School</p>
                                <p class="text-sm font-semibold text-gray-900">{{ $asset->school?->name ?? 'Unassigned' }}</p>
                            </div>
                        </div>

                        @if($asset->infrastructure)
                            <div class="flex items-start gap-3 pt-3 border-t border-gray-200">
                                <x-lucide-icon name="hard-hat" size="18" class="text-teal-600 mt-0.5" />
                                <div>
                                    <p class="text-xs text-gray-500">Located in Infrastructure</p>
                                    <p class="text-sm font-semibold text-gray-900">
                                        <a href="{{ route('infrastructure.show', $asset->infrastructure) }}" class="text-teal-600 hover:text-teal-700 hover:underline">
                                            {{ $asset->infrastructure->category }} - {{ $asset->infrastructure->name ?? $asset->infrastructure->sub_category }}
                                        </a>
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">{{ $asset->infrastructure->item_code }}</p>
                                </div>
                            </div>
                        @else
                            <div class="flex items-start gap-3 pt-3 border-t border-gray-200 bg-gray-50 rounded p-2">
                                <x-lucide-icon name="circle-slash" size="18" class="text-gray-400 mt-0.5" />
                                <div>
                                    <p class="text-xs text-gray-500">Standalone Asset</p>
                                    <p class="text-xs text-gray-600">Not tied to any infrastructure</p>
                                </div>
                            </div>
                        @endif

                        @if($asset->ward)
                            <div class="flex items-start gap-3">
                                <x-lucide-icon name="map-pin" size="18" class="text-purple-600 mt-0.5" />
                                <div>
                                    <p class="text-xs text-gray-500">Ward</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $asset->ward->name }}</p>
                                </div>
                            </div>
                        @endif

                        @if($asset->district)
                            <div class="flex items-start gap-3">
                                <x-lucide-icon name="map" size="18" class="text-purple-600 mt-0.5" />
                                <div>
                                    <p class="text-xs text-gray-500">District</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $asset->district->name }}</p>
                                </div>
                            </div>
                        @endif

                        @if($asset->region)
                            <div class="flex items-start gap-3">
                                <x-lucide-icon name="globe" size="18" class="text-purple-600 mt-0.5" />
                                <div>
                                    <p class="text-xs text-gray-500">Region</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $asset->region->name }}</p>
                                </div>
                            </div>
                        @endif

                        @if($asset->location_description)
                            <div class="flex items-start gap-3 pt-3 border-t border-gray-200">
                                <x-lucide-icon name="map-pin-off" size="18" class="text-purple-600 mt-0.5" />
                                <div>
                                    <p class="text-xs text-gray-500">Specific Location</p>
                                    <p class="text-sm font-semibold text-gray-900">{{ $asset->location_description }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Assignment -->
                <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900">Assignment</h3>
                    </div>
                    <div class="p-6">
                        @if($asset->assignedTo)
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold">
                                    {{ substr($asset->assignedTo->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $asset->assignedTo->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $asset->assignedTo->email }}</p>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <x-lucide-icon name="user-x" size="32" class="text-gray-300 mx-auto mb-2" />
                                <p class="text-sm text-gray-500">Not assigned to any user</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Audit Information -->
                <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900">Audit Trail</h3>
                    </div>
                    <div class="p-6 space-y-3 text-xs text-gray-600">
                        <div class="flex justify-between">
                            <span>Created:</span>
                            <span class="font-medium">{{ $asset->created_at->format('M j, Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Updated:</span>
                            <span class="font-medium">{{ $asset->updated_at->format('M j, Y H:i') }}</span>
                        </div>
                        @if($asset->creator)
                            <div class="flex justify-between pt-2 border-t border-gray-200">
                                <span>Created By:</span>
                                <span class="font-medium">{{ $asset->creator->name }}</span>
                            </div>
                        @endif
                        @if($asset->updater)
                            <div class="flex justify-between">
                                <span>Updated By:</span>
                                <span class="font-medium">{{ $asset->updater->name }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

