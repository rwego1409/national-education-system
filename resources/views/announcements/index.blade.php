<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Announcements</h2>
                        <a href="{{ route('announcements.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium">+ New Announcement</a>
                    </div>

                    @if($announcements->count())
                        <div class="space-y-4">
                            @foreach($announcements as $announcement)
                                <div class="border border-gray-300 rounded-lg p-4 hover:bg-gray-50">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="text-lg font-semibold">{{ $announcement->title }}</h3>
                                            <p class="text-gray-600 mt-2">{{ Str::limit($announcement->content, 150) }}</p>
                                            <p class="text-xs text-gray-500 mt-2">{{ $announcement->created_at?->format('M d, Y') ?? 'N/A' }}</p>
                                        </div>
                                        <div class="space-x-2">
                                            <a href="{{ route('announcements.show', $announcement) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">View</a>
                                            <a href="{{ route('announcements.edit', $announcement) }}" class="text-amber-600 hover:text-amber-900 text-sm font-medium">Edit</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $announcements->links() }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p>No announcements found. <a href="{{ route('announcements.create') }}" class="text-blue-600 hover:underline">Create one</a></p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
