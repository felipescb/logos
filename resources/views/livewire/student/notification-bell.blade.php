<div wire:poll.30s>
    <flux:dropdown position="top" align="end">
        <button
            type="button"
            class="relative inline-flex items-center justify-center h-10 w-10 rounded-md"
            aria-label="{{ __('student.notifications') }}"
        >
            <flux:icon icon="bell" class="h-5 w-5" style="color: #f0552a;"></flux:icon>
            @if($unreadCount > 0)
                <span class="absolute -top-0.5 -right-0.5 min-w-5 h-5 px-1 rounded-full bg-red-600 text-white text-[11px] font-semibold flex items-center justify-center">
                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                </span>
            @endif
        </button>

        <flux:menu class="w-[22rem] !bg-white dark:!bg-white text-zinc-900 dark:!text-zinc-900">
            <div class="px-3 py-2 flex items-center justify-between border-b border-zinc-200">
                <div class="text-sm font-semibold text-zinc-900">
                    {{ __('student.notifications') }}
                </div>
                @if($unreadCount > 0)
                    <button
                        type="button"
                        wire:click="markAllAsRead"
                        class="text-xs font-medium hover:underline"
                        style="color: #f0552a;"
                    >
                        {{ __('student.mark_all_as_read') }}
                    </button>
                @endif
            </div>

            <flux:menu.separator class="!bg-zinc-200" />

            @forelse($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $primary = $data['assignment_title'] ?? $data['announcement_title'] ?? $data['course_name'] ?? class_basename($notification->type);
                    $secondary = $data['course_name'] ?? ($data['author_name'] ?? null);
                    $isUnread = $notification->read_at === null;
                @endphp

                <flux:menu.item
                    as="button"
                    type="button"
                    wire:click="openNotification('{{ $notification->id }}')"
                    class="w-full hover:!bg-[#f0552a14]"
                >
                    <div class="flex items-start gap-3 w-full">
                        <div class="mt-0.5">
                            @if($isUnread)
                                <span class="inline-block w-2 h-2 rounded-full bg-[#f0552a]"></span>
                            @else
                                <span class="inline-block w-2 h-2 rounded-full bg-transparent"></span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-medium text-zinc-900 truncate">
                                {{ $primary }}
                            </div>
                            @if($secondary)
                                <div class="text-xs text-zinc-500 truncate mt-0.5">
                                    {{ $secondary }}
                                </div>
                            @endif
                            <div class="text-[11px] text-zinc-400 mt-1">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                </flux:menu.item>
            @empty
                <div class="px-3 py-8 text-center text-sm text-zinc-500">
                    {{ __('student.no_notifications') }}
                </div>
            @endforelse
        </flux:menu>
    </flux:dropdown>
</div>
