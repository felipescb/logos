{{-- isolate + explicit z-0/z-10: backdrop-filter can composite above a same-stacking sibling; pointer-events lets backdrop receive outside clicks --}}
<div class="fixed inset-0 z-[9999] isolate">
    <div
        class="absolute inset-0 z-0 bg-black/50 backdrop-blur-sm"
        @if(isset($close) && $close) wire:click="{{ $close }}" @endif
    ></div>

    <div class="pointer-events-none absolute inset-0 z-10 flex items-start justify-center p-4 sm:items-center sm:p-6">
        <div class="modal-scope pointer-events-auto relative w-full {{ $maxWidth ?? 'max-w-md' }} rounded-xl border border-gray-100 bg-white shadow-2xl">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h3 class="text-base sm:text-lg font-semibold text-gray-900">{{ $title ?? '' }}</h3>
                <button @if(isset($close) && $close) wire:click="{{ $close }}" @endif class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="px-5 py-4">
                {{ $slot }}
            </div>

            @if (isset($footer))
                <div class="px-5 py-4 border-t border-gray-100 bg-gray-50 rounded-b-xl">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>


