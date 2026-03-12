<x-app-layout>
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Classes Management</h1>
                <p class="text-gray-600 mt-1">Manage all classes in your jurisdiction</p>
            </div>
            <a href="{{ route('classes.create') }}" 
               class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                <x-lucide-icon name="plus" size="20" />
                <span>Add Class</span>
            </a>
        </div>
    </div>

    <!-- Classes Table Card -->
    <div class="bg-white rounded-xl shadow-soft border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-teal-50/50">
            <h2 class="text-lg font-semibold text-gray-900">All Classes</h2>
        </div>
        
        <div class="p-6">
            @if($classes->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Class Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Level</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">School</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Capacity</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($classes as $class)
                                <tr class="hover:bg-teal-50/30 transition-colors">
                                    <td class="px-4 py-4 font-medium text-gray-900">{{ $class->name }}</td>
                                    <td class="px-4 py-4 text-gray-600">{{ $class->level ?? 'N/A' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600">
                                        @if($class->school)
                                            <a href="{{ route('schools.show', $class->school) }}" class="text-teal-600 hover:text-teal-700">
                                                {{ $class->school->name }}
                                            </a>
                                        @else
                                            <span class="text-gray-400">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 text-center text-gray-600">{{ $class->capacity ?? 'N/A' }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('classes.show', $class) }}" 
                                               class="p-2 text-teal-600 hover:bg-teal-50 rounded-lg transition-colors" 
                                               title="View class details">
                                                <x-lucide-icon name="eye" size="18" />
                                            </a>
                                            <a href="{{ route('classes.edit', $class) }}" 
                                               class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" 
                                               title="Edit class">
                                                <x-lucide-icon name="edit" size="18" />
                                            </a>
                                            <form method="POST" action="{{ route('classes.destroy', $class) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this class?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" 
                                                        title="Delete class">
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

                <div class="mt-6">
                    {{ $classes->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <p class="text-gray-500 text-lg font-medium mb-2">No classes found</p>
                    <p class="text-gray-400 text-sm mb-6">Get started by adding your first class</p>
                    <a href="{{ route('classes.create') }}" 
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-teal-700 hover:from-teal-700 hover:to-teal-800 text-white px-6 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200">
                        <x-lucide-icon name="plus" size="20" />
                        <span>Add Class</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
