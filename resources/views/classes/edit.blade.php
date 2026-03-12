<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Class</h1>
                <p class="text-gray-600 mt-1">Update class information</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('classes.show', $class) }}" 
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
            <h2 class="text-lg font-semibold text-gray-900">Update Class Information</h2>
        </div>
        
        <form method="POST" action="{{ route('classes.update', $class) }}" class="p-6 space-y-6">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="name" :value="__('Class Name')" class="text-gray-700 font-medium mb-1.5" />
                    <x-text-input id="name" 
                                 class="block mt-1 w-full" 
                                 type="text" 
                                 name="name" 
                                 :value="old('name', $class->name)" 
                                 required 
                                 autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="level" :value="__('Level')" class="text-gray-700 font-medium mb-1.5" />
                    <select id="level" 
                            name="level" 
                            class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                            required>
                        <option value="">Select Level</option>
                        <option value="Form 1" {{ old('level', $class->level) == 'Form 1' ? 'selected' : '' }}>Form 1</option>
                        <option value="Form 2" {{ old('level', $class->level) == 'Form 2' ? 'selected' : '' }}>Form 2</option>
                        <option value="Form 3" {{ old('level', $class->level) == 'Form 3' ? 'selected' : '' }}>Form 3</option>
                        <option value="Form 4" {{ old('level', $class->level) == 'Form 4' ? 'selected' : '' }}>Form 4</option>
                        <option value="Form 5" {{ old('level', $class->level) == 'Form 5' ? 'selected' : '' }}>Form 5</option>
                        <option value="Form 6" {{ old('level', $class->level) == 'Form 6' ? 'selected' : '' }}>Form 6</option>
                        <option value="Standard 1" {{ old('level', $class->level) == 'Standard 1' ? 'selected' : '' }}>Standard 1</option>
                        <option value="Standard 2" {{ old('level', $class->level) == 'Standard 2' ? 'selected' : '' }}>Standard 2</option>
                        <option value="Standard 3" {{ old('level', $class->level) == 'Standard 3' ? 'selected' : '' }}>Standard 3</option>
                        <option value="Standard 4" {{ old('level', $class->level) == 'Standard 4' ? 'selected' : '' }}>Standard 4</option>
                        <option value="Standard 5" {{ old('level', $class->level) == 'Standard 5' ? 'selected' : '' }}>Standard 5</option>
                        <option value="Standard 6" {{ old('level', $class->level) == 'Standard 6' ? 'selected' : '' }}>Standard 6</option>
                        <option value="Standard 7" {{ old('level', $class->level) == 'Standard 7' ? 'selected' : '' }}>Standard 7</option>
                    </select>
                    <x-input-error :messages="$errors->get('level')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="school_id" :value="__('School')" class="text-gray-700 font-medium mb-1.5" />
                    <select id="school_id" 
                            name="school_id" 
                            class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm"
                            required>
                        <option value="">Select School</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" {{ old('school_id', $class->school_id) == $school->id ? 'selected' : '' }}>
                                {{ $school->name }} ({{ $school->code ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('school_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="capacity" :value="__('Capacity')" class="text-gray-700 font-medium mb-1.5" />
                    <x-text-input id="capacity" 
                                 class="block mt-1 w-full" 
                                 type="number" 
                                 name="capacity" 
                                 :value="old('capacity', $class->capacity)" 
                                 min="1" />
                    <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="description" :value="__('Description')" class="text-gray-700 font-medium mb-1.5" />
                    <textarea id="description" 
                              name="description" 
                              rows="3"
                              class="block mt-1 w-full border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-lg shadow-sm">{{ old('description', $class->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('classes.show', $class) }}" 
                   class="px-6 py-2.5 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <x-primary-button>
                    <x-lucide-icon name="save" size="18" class="mr-2" />
                    Update Class
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
