<div class="bg-white rounded-lg shadow-sm w-full">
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
                    <iframe id="lesson-video-iframe" 
                            src="" 
                            data-original-url="{{ $lesson->video_url }}"
                            class="w-full h-96 lg:h-[28rem] xl:h-[32rem]" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen
                            referrerpolicy="strict-origin-when-cross-origin">
                    </iframe>
                </div>
                <script>
                    (function() {
                        function initializeVideo() {
                            const iframe = document.getElementById('lesson-video-iframe');
                            if (!iframe) return;
                            
                            const originalUrl = iframe.getAttribute('data-original-url');
                            if (!originalUrl) return;
                            
                            // Function to extract YouTube video ID from various URL formats
                            function extractYouTubeId(url) {
                                if (!url) return null;
                                
                                // Remove any whitespace
                                url = url.trim();
                                
                                // Remove query parameters and fragments for cleaner parsing
                                const urlWithoutParams = url.split('?')[0].split('#')[0];
                                
                                const patterns = [
                                    // Embed URLs (check first): youtube.com/embed/VIDEO_ID or www.youtube.com/embed/VIDEO_ID
                                    /(?:www\.)?youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/i,
                                    // Standard watch URLs: youtube.com/watch?v=VIDEO_ID
                                    /youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/i,
                                    // Short URLs: youtu.be/VIDEO_ID
                                    /youtu\.be\/([a-zA-Z0-9_-]{11})/i,
                                    // Mobile URLs: m.youtube.com/watch?v=VIDEO_ID
                                    /m\.youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/i,
                                    // Shorts URLs: youtube.com/shorts/VIDEO_ID
                                    /youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/i,
                                    // With additional parameters: youtube.com/watch?v=VIDEO_ID&feature=share
                                    /youtube\.com\/.*[?&]v=([a-zA-Z0-9_-]{11})/i,
                                ];
                                
                                // Try patterns on both original URL and URL without params
                                const urlsToCheck = [url, urlWithoutParams];
                                
                                for (const urlToCheck of urlsToCheck) {
                                    for (const pattern of patterns) {
                                        const match = urlToCheck.match(pattern);
                                        if (match && match[1] && match[1].length === 11) {
                                            return match[1];
                                        }
                                    }
                                }
                                
                                return null;
                            }
                            
                            // Get current origin for YouTube API requirements
                            const currentOrigin = window.location.origin;
                            
                            // Check if it's a YouTube URL
                            const isYouTube = /youtube\.com|youtu\.be/i.test(originalUrl);
                            
                            if (isYouTube) {
                                // Extract video ID and convert to embed URL
                                const videoId = extractYouTubeId(originalUrl);
                                if (videoId) {
                                    // Create clean embed URL with origin parameter (required by YouTube API)
                                    // The origin parameter helps YouTube identify the source domain
                                    const embedUrl = 'https://www.youtube.com/embed/' + videoId + '?origin=' + encodeURIComponent(currentOrigin);
                                    iframe.src = embedUrl;
                                    return;
                                }
                            }
                            
                            // Check if it's a Google Meet URL
                            if (/meet\.google\.com/i.test(originalUrl)) {
                                iframe.src = originalUrl;
                                return;
                            }
                            
                            // Fallback: try to use the embed_url from backend if available
                            const backendEmbedUrl = @json($lesson->embed_url ?? null);
                            if (backendEmbedUrl) {
                                // If backend URL doesn't have origin parameter, add it
                                if (backendEmbedUrl.includes('youtube.com/embed/') && !backendEmbedUrl.includes('origin=')) {
                                    const separator = backendEmbedUrl.includes('?') ? '&' : '?';
                                    iframe.src = backendEmbedUrl + separator + 'origin=' + encodeURIComponent(currentOrigin);
                                } else {
                                    iframe.src = backendEmbedUrl;
                                }
                            } else {
                                // Last resort: use original URL
                                iframe.src = originalUrl;
                            }
                        }
                        
                        // Run when DOM is ready
                        if (document.readyState === 'loading') {
                            document.addEventListener('DOMContentLoaded', initializeVideo);
                        } else {
                            // DOM is already ready
                            initializeVideo();
                        }
                        
                        // Also run after Livewire updates (if using Livewire)
                        if (typeof Livewire !== 'undefined') {
                            Livewire.hook('morph.updated', () => {
                                setTimeout(initializeVideo, 100);
                            });
                        }
                    })();
                </script>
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
