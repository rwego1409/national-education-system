<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-purple-50/50">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Edit Asset</h2>
                        <p class="mt-1 text-sm text-gray-600">Update asset information</p>
                    </div>
                    <a href="{{ route('assets.index') }}" 
                       class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors">
                        <x-lucide-icon name="arrow-left" size="20" />
                        <span>Back to Assets</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('assets.update', $asset) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Asset Code -->
                        <div>
                            <label for="asset_code" class="block text-sm font-medium text-gray-700 mb-1">Asset Code <span class="text-red-500">*</span></label>
                            <input type="text" name="asset_code" id="asset_code" value="{{ old('asset_code', $asset->asset_code) }}" required
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., MR-01-01-001-COMP-001">
                            @error('asset_code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- School -->
                        <div>
                            <label for="school_id" class="block text-sm font-medium text-gray-700 mb-1">School <span class="text-red-500">*</span></label>
                            <select name="school_id" id="school_id" required
                                    class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                                <option value="">Select School</option>
                                @foreach($schools as $school)
                                    <option value="{{ $school->id }}" {{ old('school_id', $asset->school_id) == $school->id ? 'selected' : '' }}>
                                        {{ $school->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('school_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Asset Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $asset->name) }}" required
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., Dell OptiPlex 3050 Desktop Computer">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category <span class="text-red-500">*</span></label>
                            <select name="category" id="category" required
                                    class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                                <option value="">Select Category</option>
                                <option value="ICT Equipment" {{ old('category', $asset->category) == 'ICT Equipment' ? 'selected' : '' }}>ICT Equipment</option>
                                <option value="Furniture" {{ old('category', $asset->category) == 'Furniture' ? 'selected' : '' }}>Furniture</option>
                                <option value="Books & Learning Materials" {{ old('category', $asset->category) == 'Books & Learning Materials' ? 'selected' : '' }}>Books & Learning Materials</option>
                                <option value="Laboratory Equipment" {{ old('category', $asset->category) == 'Laboratory Equipment' ? 'selected' : '' }}>Laboratory Equipment</option>
                                <option value="Sports Equipment" {{ old('category', $asset->category) == 'Sports Equipment' ? 'selected' : '' }}>Sports Equipment</option>
                                <option value="Vehicles" {{ old('category', $asset->category) == 'Vehicles' ? 'selected' : '' }}>Vehicles</option>
                                <option value="Kitchen Equipment" {{ old('category', $asset->category) == 'Kitchen Equipment' ? 'selected' : '' }}>Kitchen Equipment</option>
                                <option value="Dormitory Assets" {{ old('category', $asset->category) == 'Dormitory Assets' ? 'selected' : '' }}>Dormitory Assets</option>
                            </select>
                            @error('category')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sub-Category -->
                        <div>
                            <label for="sub_category" class="block text-sm font-medium text-gray-700 mb-1">Sub-Category</label>
                            <input type="text" name="sub_category" id="sub_category" value="{{ old('sub_category', $asset->sub_category) }}"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., Desktop Computer">
                            @error('sub_category')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">Product Details</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Brand -->
                        <div>
                            <label for="brand" class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
                            <input type="text" name="brand" id="brand" value="{{ old('brand', $asset->brand) }}"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., Dell">
                        </div>

                        <!-- Model -->
                        <div>
                            <label for="model" class="block text-sm font-medium text-gray-700 mb-1">Model</label>
                            <input type="text" name="model" id="model" value="{{ old('model', $asset->model) }}"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., OptiPlex 3050">
                        </div>

                        <!-- Serial Number -->
                        <div>
                            <label for="serial_number" class="block text-sm font-medium text-gray-700 mb-1">Serial Number</label>
                            <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number', $asset->serial_number) }}"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., DL-2024-001">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status & Quantity -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">Status & Quantity</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Condition -->
                        <div>
                            <label for="condition" class="block text-sm font-medium text-gray-700 mb-1">Condition <span class="text-red-500">*</span></label>
                            <select name="condition" id="condition" required
                                    class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                                <option value="new" {{ old('condition', $asset->condition) == 'new' ? 'selected' : '' }}>New</option>
                                <option value="excellent" {{ old('condition', $asset->condition) == 'excellent' ? 'selected' : '' }}>Excellent</option>
                                <option value="good" {{ old('condition', $asset->condition) == 'good' ? 'selected' : '' }}>Good</option>
                                <option value="fair" {{ old('condition', $asset->condition) == 'fair' ? 'selected' : '' }}>Fair</option>
                                <option value="poor" {{ old('condition', $asset->condition) == 'poor' ? 'selected' : '' }}>Poor</option>
                                <option value="broken" {{ old('condition', $asset->condition) == 'broken' ? 'selected' : '' }}>Broken</option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                            <select name="status" id="status" required
                                    class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                                <option value="in_use" {{ old('status', $asset->status) == 'in_use' ? 'selected' : '' }}>In Use</option>
                                <option value="available" {{ old('status', $asset->status) == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="under_repair" {{ old('status', $asset->status) == 'under_repair' ? 'selected' : '' }}>Under Repair</option>
                                <option value="condemned" {{ old('status', $asset->status) == 'condemned' ? 'selected' : '' }}>Condemned</option>
                                <option value="lost" {{ old('status', $asset->status) == 'lost' ? 'selected' : '' }}>Lost</option>
                                <option value="disposed" {{ old('status', $asset->status) == 'disposed' ? 'selected' : '' }}>Disposed</option>
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantity <span class="text-red-500">*</span></label>
                            <input type="number" name="quantity" id="quantity" value="{{ old('quantity', $asset->quantity) }}" required min="1"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Information -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">Financial Information</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Unit Value -->
                        <div>
                            <label for="unit_value" class="block text-sm font-medium text-gray-700 mb-1">Unit Value (TZS)</label>
                            <input type="number" name="unit_value" id="unit_value" value="{{ old('unit_value', $asset->unit_value) }}" step="0.01" min="0"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., 1500000">
                            <p class="mt-1 text-xs text-gray-500">Total value will be calculated automatically</p>
                        </div>

                        <!-- Purchase Date -->
                        <div>
                            <label for="purchase_date" class="block text-sm font-medium text-gray-700 mb-1">Purchase Date</label>
                            <input type="date" name="purchase_date" id="purchase_date" value="{{ old('purchase_date', $asset->purchase_date?->format('Y-m-d')) }}"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                        </div>

                        <!-- Warranty Expiry -->
                        <div>
                            <label for="warranty_expiry" class="block text-sm font-medium text-gray-700 mb-1">Warranty Expiry</label>
                            <input type="date" name="warranty_expiry" id="warranty_expiry" value="{{ old('warranty_expiry', $asset->warranty_expiry?->format('Y-m-d')) }}"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                        </div>

                        <!-- Supplier -->
                        <div>
                            <label for="supplier" class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                            <input type="text" name="supplier" id="supplier" value="{{ old('supplier', $asset->supplier) }}"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., Tanzania Computer Supplies Ltd">
                        </div>

                        <!-- Invoice Number -->
                        <div class="md:col-span-2">
                            <label for="invoice_number" class="block text-sm font-medium text-gray-700 mb-1">Invoice Number</label>
                            <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number', $asset->invoice_number) }}"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., INV-2024-001">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Location & Assignment -->
            <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">Location & Assignment</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Infrastructure Link (Optional) -->
                        <div class="md:col-span-2">
                            <label for="infrastructure_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Located in Infrastructure <span class="text-xs text-gray-500">(Optional - for items in specific rooms/buildings)</span>
                            </label>
                            <select name="infrastructure_id" id="infrastructure_id"
                                    class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                                <option value="">Not tied to infrastructure (standalone asset)</option>
                                @foreach($infrastructure as $item)
                                    <option value="{{ $item->id }}" {{ old('infrastructure_id', $asset->infrastructure_id) == $item->id ? 'selected' : '' }}>
                                        {{ $item->category }} - {{ $item->name ?? $item->sub_category }} ({{ $item->school?->name }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500">
                                💡 Leave blank for standalone assets like vehicles, portable equipment, or items not in a specific room/building.
                            </p>
                        </div>

                        <!-- Location Description -->
                        <div>
                            <label for="location_description" class="block text-sm font-medium text-gray-700 mb-1">Location Description</label>
                            <input type="text" name="location_description" id="location_description" value="{{ old('location_description', $asset->location_description) }}"
                                   class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                   placeholder="e.g., Computer Lab, Standard 5 Classroom">
                        </div>

                        <!-- Assigned To User -->
                        <div>
                            <label for="assigned_to_user_id" class="block text-sm font-medium text-gray-700 mb-1">Assigned To</label>
                            <select name="assigned_to_user_id" id="assigned_to_user_id"
                                    class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm">
                                <option value="">Not Assigned</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to_user_id', $asset->assigned_to_user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="w-full border-gray-300 focus:border-purple-500 focus:ring-purple-500 rounded-lg shadow-sm"
                                  placeholder="Any additional information about this asset...">{{ old('notes', $asset->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('assets.index') }}" 
                   class="px-6 py-3 text-gray-700 bg-gray-200 hover:bg-gray-300 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                    <x-lucide-icon name="save" size="20" />
                    <span>Update Asset</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

