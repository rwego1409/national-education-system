<div class="sticky top-0 right-0 z-10 bg-white border-b border-gray-200">
    <div class="px-6 py-4 flex items-center justify-between">
        <div class="flex items-center space-x-4">
            @if ($backRoute ?? false)
                <a href="{{ $backRoute }}" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
            @endif
            <div>
                @if (isset($title))
                    <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
                @else
                    <div class="text-2xl font-bold text-gray-900">
                        {{ $slot }}
                    </div>
                @endif
                @if ($description ?? false)
                    <p class="text-sm text-gray-500">{{ $description }}</p>
                @endif
            </div>
        </div>
        @if (isset($actions))
            <div class="flex items-center space-x-2">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>
