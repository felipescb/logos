@php
    $currentPage = $paginator->currentPage();
    $lastPage = $paginator->lastPage();
    $resolvedPageName = $pageName ?? $paginator->getPageName();
    $showTopBorder = $showTopBorder ?? true;
    $metaTextClass = $metaTextClass ?? 'text-gray-500';
    $wrapperClass = $wrapperClass ?? '';
    $controlsClass = $controlsClass ?? '';
@endphp

@if($lastPage > 1)
    <div class="{{ $showTopBorder ? 'mt-4 border-t border-gray-200 pt-3' : 'mt-4' }} {{ $wrapperClass }}">
        <div class="flex flex-wrap items-center justify-between gap-3 {{ $controlsClass }}">
            <p class="text-xs font-medium {{ $metaTextClass }}">
                {{ $paginator->firstItem() ?? 0 }}-{{ $paginator->lastItem() ?? 0 }} / {{ $paginator->total() }}
            </p>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    wire:click="previousPage('{{ $resolvedPageName }}')"
                    wire:loading.attr="disabled"
                    @disabled($paginator->onFirstPage())
                    class="inline-flex items-center rounded-lg border border-[#f0552a] px-3 py-1.5 text-xs font-bold uppercase text-[#f0552a] transition-colors hover:bg-[#f0552a] hover:text-white disabled:cursor-not-allowed disabled:opacity-40"
                >
                    {{ __('pagination.previous') }}
                </button>

                <span class="rounded-lg bg-[#f0552a]/10 px-2.5 py-1 text-xs font-bold text-[#2a2320]">
                    {{ $currentPage }} / {{ $lastPage }}
                </span>

                <button
                    type="button"
                    wire:click="nextPage('{{ $resolvedPageName }}')"
                    wire:loading.attr="disabled"
                    @disabled(! $paginator->hasMorePages())
                    class="inline-flex items-center rounded-lg border border-[#f0552a] px-3 py-1.5 text-xs font-bold uppercase text-[#f0552a] transition-colors hover:bg-[#f0552a] hover:text-white disabled:cursor-not-allowed disabled:opacity-40"
                >
                    {{ __('pagination.next') }}
                </button>
            </div>
        </div>
    </div>
@endif
