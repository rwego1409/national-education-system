<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-4">Pending Approvals</h2>
                    
                    @if($approvals->count())
                        <div class="space-y-4">
                            @foreach($approvals as $approval)
                                <div class="border border-gray-300 rounded-lg p-4 hover:bg-gray-50">
                                    <p class="text-gray-700">{{ $approval->description ?? 'Approval required' }}</p>
                                    <p class="text-xs text-gray-500 mt-2">{{ $approval->created_at?->format('M d, Y') ?? 'N/A' }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $approvals->links() }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p>No pending approvals.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
