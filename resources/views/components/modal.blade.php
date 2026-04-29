@teleport('body')
    {{-- isolate + explicit z-0/z-10: backdrop-filter can composite above a same-stacking sibling; pointer-events lets backdrop receive outside clicks --}}
    <div class="fixed inset-0 isolate z-[2147483647]" style="z-index: 2147483647 !important;">
        <div
            class="absolute inset-0 z-0 bg-black/50 backdrop-blur-sm"
            @if(isset($close) && $close) wire:click="{{ $close }}" @endif
        ></div>

        <div class="pointer-events-none absolute inset-0 z-10 flex min-h-dvh items-start justify-center overflow-y-auto p-4 sm:p-6">
            <div class="modal-scope pointer-events-auto relative flex max-h-[calc(100dvh-2rem)] w-full {{ $maxWidth ?? 'max-w-md' }} flex-col rounded-xl border border-gray-100 bg-white shadow-2xl sm:max-h-[calc(100dvh-3rem)]">
                <div class="flex shrink-0 items-center justify-between border-b border-gray-100 px-5 py-4">
                    <h3 class="text-base sm:text-lg font-semibold text-gray-900">{{ $title ?? '' }}</h3>
                    <button @if(isset($close) && $close) wire:click="{{ $close }}" @endif class="text-gray-400 hover:text-gray-600 transition-colors duration-150 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="min-h-0 flex-1 overflow-y-auto px-5 py-4">
                    {{ $slot }}
                </div>

                @if (isset($footer))
                    <div class="shrink-0 rounded-b-xl border-t border-gray-100 bg-gray-50 px-5 py-4">
                        {{ $footer }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endteleport


