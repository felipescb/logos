@props([
    'videoUrl' => '',
    'embedUrl' => null,
    'iframeId' => 'lesson-video-iframe',
])

@if($videoUrl)
    <div {{ $attributes->merge(['class' => 'bg-[#FFAF35] rounded-lg overflow-hidden shadow-xl aspect-video']) }}>
        <iframe
            id="{{ $iframeId }}"
            src=""
            data-original-url="{{ $videoUrl }}"
            class="w-full h-full"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen
            referrerpolicy="strict-origin-when-cross-origin"
        ></iframe>
    </div>
    <script>
        (function() {
            const iframeId = @json($iframeId);
            const backendEmbedUrl = @json($embedUrl);

            function initializeVideo() {
                const iframe = document.getElementById(iframeId);
                if (!iframe) return;

                const originalUrl = iframe.getAttribute('data-original-url');
                if (!originalUrl) return;

                function extractYouTubeId(url) {
                    if (!url) return null;
                    url = url.trim();
                    const urlWithoutParams = url.split('?')[0].split('#')[0];

                    const patterns = [
                        /(?:www\.)?youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/i,
                        /youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/i,
                        /youtu\.be\/([a-zA-Z0-9_-]{11})/i,
                        /m\.youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/i,
                        /youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/i,
                        /youtube\.com\/.*[?&]v=([a-zA-Z0-9_-]{11})/i,
                    ];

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

                const currentOrigin = window.location.origin;
                const isYouTube = /youtube\.com|youtu\.be/i.test(originalUrl);

                if (isYouTube) {
                    const videoId = extractYouTubeId(originalUrl);
                    if (videoId) {
                        iframe.src = 'https://www.youtube.com/embed/' + videoId + '?origin=' + encodeURIComponent(currentOrigin);
                        return;
                    }
                }

                if (/meet\.google\.com/i.test(originalUrl)) {
                    iframe.src = originalUrl;
                    return;
                }

                if (backendEmbedUrl) {
                    if (backendEmbedUrl.includes('youtube.com/embed/') && !backendEmbedUrl.includes('origin=')) {
                        const separator = backendEmbedUrl.includes('?') ? '&' : '?';
                        iframe.src = backendEmbedUrl + separator + 'origin=' + encodeURIComponent(currentOrigin);
                    } else {
                        iframe.src = backendEmbedUrl;
                    }
                } else {
                    iframe.src = originalUrl;
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializeVideo);
            } else {
                initializeVideo();
            }

            if (typeof Livewire !== 'undefined') {
                Livewire.hook('morph.updated', () => {
                    setTimeout(initializeVideo, 100);
                });
            }
        })();
    </script>
@endif
