@php
    $impersonatorId = session('impersonator_id');
@endphp

@if($impersonatorId)
    <div class="bg-[#f8c34f] border-b border-black/10">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-2 md:px-8">
            <p class="text-xs font-bold uppercase tracking-wide text-[#2a2320]">
                {{ __('admin.impersonation_active_banner') }}
            </p>

            <form method="POST" action="{{ route('impersonation.stop') }}">
                @csrf
                <flux:button type="submit" size="sm" variant="filled">
                    {{ __('admin.impersonation_stop_button') }}
                </flux:button>
            </form>
        </div>
    </div>
@endif

