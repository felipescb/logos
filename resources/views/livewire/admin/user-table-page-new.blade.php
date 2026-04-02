<div class="space-y-8">
    {{-- Title --}}
    <div>
        <h1 class="text-3xl md:text-4xl font-bold uppercase text-white">{{ __('admin.user_management') }}</h1>
        <p class="text-white/70 mt-2 text-sm md:text-base">{{ __('admin.manage_users_and_roles') }}</p>
    </div>

    {{-- Orange card wrapping everything --}}
    <div class="rounded-2xl bg-[#f0552a] p-6 md:p-10 space-y-6">

        {{-- Action buttons --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            @if($roleFilter)
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center rounded-full bg-white/20 px-4 py-1.5 text-sm font-semibold text-white">
                        {{ __('admin.role') }}: {{ __('admin.roles.' . $roleFilter) }}
                    </span>
                    <a href="{{ route('admin.users') }}" class="text-white/80 hover:text-white text-sm underline">
                        {{ __('admin.clear_filters') }}
                    </a>
                </div>
            @else
                <div></div>
            @endif

            <div class="flex items-center gap-3">
                <button
                    wire:click="showBulkCreate"
                    class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.02]"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18" />
                    </svg>
                    {{ __('admin.bulk_create') }}
                </button>

                <button
                    wire:click="showCreate"
                    class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.02]"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    {{ __('admin.add_user') }}
                </button>
            </div>
        </div>

        {{-- Page alerts (Livewire state; survives PowerGrid refresh — dismiss manually) --}}
        @if($pageMessage)
            <div class="rounded-xl bg-[#f8c34f] p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3 text-[#2a2320]">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-semibold">{{ $pageMessage }}</span>
                    </div>
                    <flux:button type="button" wire:click="dismissPageAlert" variant="ghost" class="shrink-0 text-[#2a2320] hover:bg-black/10">
                        {{ __('ui.common.close') }}
                    </flux:button>
                </div>
            </div>
        @elseif($pageError)
            <div class="rounded-xl bg-red-100 p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3 text-red-800">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span class="text-sm font-semibold">{{ $pageError }}</span>
                    </div>
                    <flux:button type="button" wire:click="dismissPageAlert" variant="ghost" class="shrink-0 text-red-900 hover:bg-red-200/60">
                        {{ __('ui.common.close') }}
                    </flux:button>
                </div>
            </div>
        @endif

        {{-- PowerGrid Table (white card) --}}
        <div class="rounded-xl bg-white p-4 md:p-6 shadow">
            <div class="overflow-x-auto">
                <livewire:admin.user-table />
            </div>
        </div>

        {{-- Quick Role Filter Cards --}}
        <div>
            <h3 class="text-base font-bold text-white mb-4">{{ __('admin.user_filters') }}</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="{{ route('admin.users', ['role' => 'admin']) }}"
                   class="flex items-center justify-center rounded-xl bg-white px-4 py-5 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.03] {{ $roleFilter === 'admin' ? 'ring-2 ring-[#f8c34f] bg-[#f8c34f]' : '' }}">
                    <span class="text-xs md:text-sm leading-tight">{{ __('admin.administrators') }}</span>
                </a>
                <a href="{{ route('admin.users', ['role' => 'professor']) }}"
                   class="flex items-center justify-center rounded-xl bg-white px-4 py-5 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.03] {{ $roleFilter === 'professor' ? 'ring-2 ring-[#f8c34f] bg-[#f8c34f]' : '' }}">
                    <span class="text-xs md:text-sm leading-tight">{{ __('admin.professors') }}</span>
                </a>
                <a href="{{ route('admin.users', ['role' => 'student']) }}"
                   class="flex items-center justify-center rounded-xl bg-white px-4 py-5 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:scale-[1.03] {{ $roleFilter === 'student' ? 'ring-2 ring-[#f8c34f] bg-[#f8c34f]' : '' }}">
                    <span class="text-xs md:text-sm leading-tight">{{ __('admin.students') }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Modals (shared between old and new views) --}}
    @include('livewire.admin.modals.user-bulk-create')
    @include('livewire.admin.modals.user-create')
    @include('livewire.admin.modals.user-edit')
</div>
