<div class="bg-white rounded-lg shadow-sm border">
    <!-- Lesson Header -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                @if($lesson->hasImage())
                    <!-- Small Lesson Image in Header -->
                    <div class="flex-shrink-0">
                        <img src="{{ $lesson->image_url }}" 
                             alt="{{ $lesson->title }}" 
                             class="w-16 h-16 rounded-lg shadow-sm object-cover border-2 border-gray-100">
                    </div>
                @endif
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">{{ $lesson->title }}</h2>
                    <p class="text-sm text-gray-500 mt-1">{{ __('student.lesson') }} {{ $lesson->order }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                @if($isCompleted)
                    <button wire:click="markLessonIncomplete" 
                            class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        {{ __('student.mark_incomplete') }}
                    </button>
                @else
                    <button wire:click="markLessonComplete" 
                            class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer">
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
    <div class="p-8">
        <!-- Media Section -->
        <div class="mb-8">
            @if($lesson->video_url)
                <!-- Video - Full Width Priority -->
                <div class="bg-gray-100 rounded-lg overflow-hidden shadow-lg">
                    <iframe src="{{ $lesson->embed_url ?? $lesson->video_url }}" 
                            class="w-full h-96 lg:h-[28rem] xl:h-[32rem]" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
            @elseif($lesson->hasImage())
                <!-- Image Only - Centered -->
                <div class="flex justify-center">
                    <div class="max-w-3xl">
                        <img src="{{ $lesson->image_url }}" 
                             alt="{{ $lesson->title }}" 
                             class="w-full h-auto rounded-lg shadow-lg max-h-96 object-contain">
                    </div>
                </div>
            @endif
        </div>

        <!-- Lesson Content -->
        @if($lesson->content)
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">{{ __('student.lesson_content') }}</h3>
                <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                    {!! nl2br(e($lesson->content)) !!}
                </div>
            </div>
        @endif

        @if($lesson->learning_objectives)
            <!-- Learning Objectives -->
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-gray-900 mb-6">{{ __('student.learning_objectives') }}</h3>
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6">
                    <div class="prose prose-lg max-w-none text-blue-900 leading-relaxed">
                        {!! nl2br(e($lesson->learning_objectives)) !!}
                    </div>
                </div>
            </div>
        @endif

        <!-- Lesson Navigation -->
        <div class="flex items-center justify-between pt-8 border-t border-gray-200 mt-8">
            @if($this->getPreviousLesson())
                <a href="{{ route('student.lesson.view', $this->getPreviousLesson()->id) }}" 
                   class="inline-flex items-center px-6 py-3 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer transition-colors duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    <div class="text-left">
                        <div class="text-xs text-gray-500">{{ __('student.previous') }}</div>
                        <div class="font-medium">{{ Str::limit($this->getPreviousLesson()->title, 30) }}</div>
                    </div>
                </a>
            @else
                <div></div>
            @endif

            @if($this->getNextLesson())
                <a href="{{ route('student.lesson.view', $this->getNextLesson()->id) }}" 
                   class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 cursor-pointer transition-colors duration-150">
                    <div class="text-right">
                        <div class="text-xs text-blue-100">{{ __('student.next') }}</div>
                        <div class="font-medium">{{ Str::limit($this->getNextLesson()->title, 30) }}</div>
                    </div>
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
