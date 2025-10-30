<div class="space-y-4">
    @if($announcements->count() > 0)
        @foreach($announcements as $announcement)
            <div class="border-l-4 {{ $announcement->type === 'urgent' ? 'border-red-500' : ($announcement->type === 'warning' ? 'border-yellow-500' : ($announcement->type === 'success' ? 'border-green-500' : 'border-blue-500')) }} {{ $announcement->type_class }} p-3 rounded-r-lg shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-1">
                            <flux:icon name="{{ $announcement->type_icon }}" class="w-4 h-4 {{ $announcement->type === 'info' ? 'text-blue-600' : ($announcement->type === 'warning' ? 'text-yellow-600' : ($announcement->type === 'success' ? 'text-green-600' : ($announcement->type === 'urgent' ? 'text-red-600' : 'text-gray-600'))) }}" />
                            <h4 class="font-semibold text-{{ $announcement->type }}-900 text-sm">{{ $announcement->title }}</h4>
                            @if($announcement->priority === 'high')
                                <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-orange-100 text-orange-800">
                                    {{ __('student.high_priority') }}
                                </span>
                            @endif
                        </div>
                        
                        <p class="text-{{ $announcement->type }}-800 text-xs mb-1 whitespace-pre-wrap">{{ $announcement->content }}</p>
                        
                        <div class="flex items-center text-xs text-{{ $announcement->type }}-600 space-x-2">
                            @if(!$this->course || !$this->course->id)
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full font-medium">
                                    {{ $announcement->course->name }}
                                </span>
                            @endif
                            <span>{{ __('student.by') }} {{ $announcement->user->name }}</span>
                            <span>{{ $announcement->created_at->locale('pt_BR')->translatedFormat('d \d\e M H:i') }}</span>
                            @if($announcement->expires_at)
                                <span>{{ __('student.expires') }}: {{ $announcement->expires_at->locale('pt_BR')->translatedFormat('d \d\e M H:i') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="text-center py-8 text-gray-500">
            <flux:icon name="megaphone" class="w-8 h-8 mx-auto mb-2 text-gray-400" />
            <p class="text-sm">{{ __('student.no_announcements_at_this_time') }}</p>
        </div>
    @endif
</div>
