<div class="space-y-4">
    @if($announcements->count() > 0)
        @foreach($announcements as $announcement)
            <div class="bg-white/10 border border-white/20 p-3 rounded-lg">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-1">
                            <h4 class="font-semibold text-white text-sm">{{ $announcement->title }}</h4>
                            @if($announcement->priority === 'high')
                                <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-yellow-500/30 text-yellow-200 border border-yellow-500/50">
                                    {{ __('student.high_priority') }}
                                </span>
                            @endif
                        </div>
                        
                        <p class="text-white/90 text-xs mb-2 whitespace-pre-wrap">{{ $announcement->content }}</p>
                        
                        <div class="flex items-center text-xs text-white/70 space-x-2 flex-wrap">
                            <span>{{ __('student.by') }} {{ $announcement->user->name }}</span>
                            <span>•</span>
                            <span>{{ $announcement->created_at->locale('pt_BR')->translatedFormat('d \d\e M H:i') }}</span>
                            @if($announcement->expires_at)
                                <span>•</span>
                                <span>{{ __('student.expires') }}: {{ $announcement->expires_at->locale('pt_BR')->translatedFormat('d \d\e M H:i') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="text-center py-8 text-white/70">
            <svg class="w-8 h-8 mx-auto mb-2 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
            </svg>
            <p class="text-sm">{{ __('student.no_announcements_at_this_time') }}</p>
        </div>
    @endif
</div>
