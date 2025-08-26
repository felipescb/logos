<div class="bg-white rounded-lg shadow-sm border">
    <!-- Lesson Header -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ $lesson->title }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ __('student.lesson') }} {{ $lesson->order }}</p>
            </div>
            <div class="flex items-center space-x-3">
                @if($isCompleted)
                    <button wire:click="markLessonIncomplete" 
                            class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        {{ __('student.mark_incomplete') }}
                    </button>
                @else
                    <button wire:click="markLessonComplete" 
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ __('student.mark_complete') }}
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Lesson Content -->
    <div class="p-6">
        @if($lesson->video_url)
            <!-- Video Section -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('student.video_lesson') }}</h3>
                <div class="aspect-w-16 aspect-h-9 bg-gray-100 rounded-lg overflow-hidden">
                    <iframe src="{{ $lesson->embed_url ?? $lesson->video_url }}" 
                            class="w-full h-full" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
            </div>
        @endif

        <!-- Lesson Content -->
        <div class="mb-8">
            <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('student.lesson_content') }}</h3>
            <div class="prose max-w-none">
                {!! nl2br(e($lesson->content)) !!}
            </div>
        </div>

        @if($lesson->learning_objectives)
            <!-- Learning Objectives -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('student.learning_objectives') }}</h3>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="prose max-w-none text-blue-900">
                        {!! nl2br(e($lesson->learning_objectives)) !!}
                    </div>
                </div>
            </div>
        @endif

        <!-- Lesson Navigation -->
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
            @if($this->getPreviousLesson())
                <a href="{{ route('student.lesson.view', $this->getPreviousLesson()->id) }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    {{ __('student.previous') }}: {{ $this->getPreviousLesson()->title }}
                </a>
            @else
                <div></div>
            @endif

            @if($this->getNextLesson())
                <a href="{{ route('student.lesson.view', $this->getNextLesson()->id) }}" 
                   class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer">
                    {{ __('student.next') }}: {{ $this->getNextLesson()->title }}
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            @else
                <div></div>
            @endif
        </div>
    </div>
</div>
