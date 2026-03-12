<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Staff Member</h1>
                <p class="text-gray-600 mt-1">Update staff member information</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('staff.show', $member) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    <x-lucide-icon name="arrow-left" size="18" />
                    <span>Back to Details</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">Update Staff Member Information</h2>
        </div>
        
        <form method="POST" action="{{ route('staff.update', $member) }}" class="p-6 space-y-6">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="name" :value="__('Full Name')" class="text-gray-700 font-medium mb-1.5" />
                    <x-text-input id="name" 
                                 class="block mt-1 w-full" 
                                 type="text" 
                                 name="name" 
                                 :value="old('name', $member->name)" 
                                 required 
                                 autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 font-medium mb-1.5" />
                    <x-text-input id="email" 
                                 class="block mt-1 w-full" 
                                 type="email" 
                                 name="email" 
                                 :value="old('email', $member->email)" 
                                 required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" :value="__('Phone Number')" class="text-gray-700 font-medium mb-1.5" />
                    <x-text-input id="phone" 
                                 class="block mt-1 w-full" 
                                 type="text" 
                                 name="phone" 
                                 :value="old('phone', $member->phone)" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="status" :value="__('Status')" class="text-gray-700 font-medium mb-1.5" />
                    <select id="status" 
                            name="status" 
                            class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                            required>
                        <option value="active" {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $member->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('staff.show', $member) }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <x-primary-button>
                    <x-lucide-icon name="save" size="18" class="mr-2" />
                    Update Staff Member
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
