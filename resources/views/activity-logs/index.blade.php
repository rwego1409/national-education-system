<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-4">Activity Logs</h2>
                    
                    @if($logs->count())
                        <table class="w-full border-collapse border border-gray-300">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">User</th>
                                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Action</th>
                                    <th class="border border-gray-300 px-4 py-3 text-left font-semibold">Description</th>
                                    <th class="border border-gray-300 px-4 py-3 text-center font-semibold">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border border-gray-300 px-4 py-3">{{ $log->user_id ?? 'System' }}</td>
                                        <td class="border border-gray-300 px-4 py-3">{{ ucfirst($log->action ?? 'N/A') }}</td>
                                        <td class="border border-gray-300 px-4 py-3">{{ $log->description ?? 'N/A' }}</td>
                                        <td class="border border-gray-300 px-4 py-3 text-center">{{ $log->created_at?->format('M d, Y H:i') ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-6">
                            {{ $logs->links() }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <p>No activity logs found.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
