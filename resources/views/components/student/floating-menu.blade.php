@php
    // Get current course if viewing a course page
    $currentCourse = null;
    $courseProgress = 0;
    $completedModules = 0;
    $totalModules = 0;
    
    // Get all enrolled courses for dropdown
    $enrolledCourses = auth()->user()->enrolledCourses()->orderBy('name')->get();
    
    try {
        if (request()->routeIs('student.course.view')) {
            $currentCourse = request()->route('course');
            if ($currentCourse && $currentCourse instanceof \App\Models\Course) {
                // Calculate course progress
                $totalLessons = $currentCourse->lessons()->count();
                if ($totalLessons > 0) {
                    $completedLessons = \App\Models\LessonProgress::where('user_id', auth()->id())
                        ->whereHas('lesson', function($query) use ($currentCourse) {
                            $query->where('course_id', $currentCourse->id);
                        })
                        ->where('is_completed', true)
                        ->count();
                    $courseProgress = round(($completedLessons / $totalLessons) * 100);
                }
                
                // Calculate modules progress
                if ($currentCourse->isModular()) {
                    $totalModules = $currentCourse->modules()->count();
                    $completedModules = 0;
                    foreach ($currentCourse->modules as $module) {
                        $moduleLessons = $module->lessons()->count();
                        if ($moduleLessons > 0) {
                            $moduleCompleted = \App\Models\LessonProgress::where('user_id', auth()->id())
                                ->whereHas('lesson', function($query) use ($module) {
                                    $query->where('module_id', $module->id);
                                })
                                ->where('is_completed', true)
                                ->count();
                            if ($moduleCompleted == $moduleLessons) {
                                $completedModules++;
                            }
                        }
                    }
                } else {
                    $totalModules = $currentCourse->lessons()->count();
                    $completedModules = max(0, round(($courseProgress / 100) * $totalModules));
                }
            }
        }
        
        // If not on course page or course not found, show overall progress or selected course
        if (!$currentCourse) {
            // Check if there's a selected course in localStorage (will be handled by JS)
            // For now, show overall progress
            if ($enrolledCourses->count() > 0) {
                $totalLessonsAll = 0;
                $completedLessonsAll = 0;
                foreach ($enrolledCourses as $course) {
                    $courseLessons = $course->lessons()->count();
                    $totalLessonsAll += $courseLessons;
                    if ($courseLessons > 0) {
                        $completedLessonsAll += \App\Models\LessonProgress::where('user_id', auth()->id())
                            ->whereHas('lesson', function($query) use ($course) {
                                $query->where('course_id', $course->id);
                            })
                            ->where('is_completed', true)
                            ->count();
                    }
                }
                if ($totalLessonsAll > 0) {
                    $courseProgress = round(($completedLessonsAll / $totalLessonsAll) * 100);
                }
                $totalModules = $enrolledCourses->count();
                $completedModules = 0;
            }
        }
    } catch (\Exception $e) {
        // Fallback values if there's an error
        $courseProgress = 0;
        $completedModules = 0;
        $totalModules = 0;
    }
    
    $courseTitle = $currentCourse 
        ? strtoupper($currentCourse->name)
        : ($enrolledCourses->count() > 1 ? 'SELECIONE UM CURSO' : 'FORMAÇÃO EM ECONOMIA CRIATIVA PARA AGENTES CULTURAIS UNIVERSITÁRIOS');
    
    // Prepare course data for JavaScript
    $coursesData = $enrolledCourses->map(function($course) use ($currentCourse) {
        $totalLessons = $course->lessons()->count();
        $completedLessons = 0;
        $totalModules = 0;
        $completedModules = 0;
        
        if ($totalLessons > 0) {
            $completedLessons = \App\Models\LessonProgress::where('user_id', auth()->id())
                ->whereHas('lesson', function($query) use ($course) {
                    $query->where('course_id', $course->id);
                })
                ->where('is_completed', true)
                ->count();
        }
        
        if ($course->isModular()) {
            $totalModules = $course->modules()->count();
            foreach ($course->modules as $module) {
                $moduleLessons = $module->lessons()->count();
                if ($moduleLessons > 0) {
                    $moduleCompleted = \App\Models\LessonProgress::where('user_id', auth()->id())
                        ->whereHas('lesson', function($query) use ($module) {
                            $query->where('module_id', $module->id);
                        })
                        ->where('is_completed', true)
                        ->count();
                    if ($moduleCompleted == $moduleLessons) {
                        $completedModules++;
                    }
                }
            }
        } else {
            $totalModules = $totalLessons;
            $completedModules = max(0, round(($completedLessons / max($totalLessons, 1)) * 100) / 100 * $totalModules);
        }
        
        $progress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;
        
        return [
            'id' => $course->id,
            'name' => strtoupper($course->name),
            'slug' => $course->slug,
            'progress' => $progress,
            'completedModules' => $completedModules,
            'totalModules' => $totalModules,
            'isCurrent' => $currentCourse && $currentCourse->id === $course->id
        ];
    })->toJson();
@endphp

<div id="floating-menu-container" class="hidden lg:block fixed left-0 top-[120px] h-auto max-h-[calc(100vh-120px)] w-80 bg-white z-[60] shadow-2xl overflow-y-auto transition-all duration-300 transform -translate-x-full" style="cursor: move;">
    {{-- Red Header (Draggable) --}}
    <div id="floating-menu-header" class="bg-[#e54a2a] text-white px-6 py-5 flex items-center justify-center relative cursor-move">
        <a href="{{ route('student.dashboard') }}" class="absolute left-4 text-white hover:text-white/80 transition-colors z-10" onclick="event.stopPropagation();">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h2 class="text-lg font-bold uppercase">MEU APRENDIZADO</h2>
        <button id="minimize-btn" class="absolute right-4 text-white hover:text-white/80 transition-colors z-10" onclick="event.stopPropagation(); event.preventDefault(); toggleMenu(event);">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Orange Progress Card with Course Slider --}}
    <div id="course-card" class="bg-[#f0552a] rounded-lg mx-4 mt-8 overflow-hidden cursor-pointer hover:opacity-90 transition-opacity">
        @if($enrolledCourses->count() > 1)
            {{-- Course Slider Navigation --}}
            <div class="px-6 pt-6 pb-4 flex items-center justify-between">
                <button id="course-prev" onclick="previousCourse();" class="text-[#2a2320] hover:text-[#2a2320]/70 transition-colors p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                
                <div id="course-slider" class="flex-1 mx-4 overflow-hidden relative">
                    <div id="course-slider-track" class="flex transition-transform duration-300 ease-in-out" style="transform: translateX(0px);">
                        @foreach($enrolledCourses as $index => $course)
                            @php
                                $courseTotalLessons = $course->lessons()->count();
                                $courseCompletedLessons = $courseTotalLessons > 0 ? \App\Models\LessonProgress::where('user_id', auth()->id())
                                    ->whereHas('lesson', function($query) use ($course) {
                                        $query->where('course_id', $course->id);
                                    })
                                    ->where('is_completed', true)
                                    ->count() : 0;
                                $courseProgressPct = $courseTotalLessons > 0 ? round(($courseCompletedLessons / $courseTotalLessons) * 100) : 0;
                                
                                if ($course->isModular()) {
                                    $courseTotalModules = $course->modules()->count();
                                    $courseCompletedModules = 0;
                                    foreach ($course->modules as $module) {
                                        $moduleLessons = $module->lessons()->count();
                                        if ($moduleLessons > 0) {
                                            $moduleCompleted = \App\Models\LessonProgress::where('user_id', auth()->id())
                                                ->whereHas('lesson', function($query) use ($module) {
                                                    $query->where('module_id', $module->id);
                                                })
                                                ->where('is_completed', true)
                                                ->count();
                                            if ($moduleCompleted == $moduleLessons) {
                                                $courseCompletedModules++;
                                            }
                                        }
                                    }
                                } else {
                                    $courseTotalModules = $courseTotalLessons;
                                    $courseCompletedModules = max(0, round(($courseProgressPct / 100) * $courseTotalModules));
                                }
                            @endphp
                            <div class="course-slide min-w-full flex-shrink-0 px-2" data-course-id="{{ $course->id }}" data-course-slug="{{ $course->slug }}" 
                                 data-course-progress="{{ $courseProgressPct }}" 
                                 data-course-modules="{{ $courseCompletedModules }}/{{ $courseTotalModules }}">
                                <h3 class="text-[#2a2320] font-bold text-sm uppercase leading-tight text-center">
                                    {{ strtoupper($course->name) }}
                                </h3>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <button id="course-next" onclick="nextCourse();" class="text-[#2a2320] hover:text-[#2a2320]/70 transition-colors p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        @else
            {{-- Single Course Title --}}
            <div class="px-6 pt-6 pb-4">
                <h3 class="text-[#2a2320] font-bold text-sm uppercase leading-tight">
                    {{ $courseTitle }}
                </h3>
            </div>
        @endif
        
        {{-- Progress Bar Section (White/Yellow Background) --}}
        <div class="bg-[#f8c34f] px-6 pt-4 pb-6">
            <div class="flex justify-between items-center mb-3">
                <span id="course-progress-percent" class="text-[#2a2320] font-semibold text-lg">{{ $courseProgress }}%</span>
                <span id="course-modules" class="text-[#2a2320] font-semibold text-lg">{{ $completedModules }}/{{ $totalModules }} módulos</span>
            </div>
            <div class="w-full bg-[#f0552a]/20 rounded-full h-3 border border-[#f0552a]/30">
                <div id="course-progress-bar" class="bg-[#f0552a] h-3 rounded-full transition-all duration-300" style="width: {{ $courseProgress }}%"></div>
            </div>
        </div>
    </div>

    {{-- Orange Section with Buttons --}}
    <div id="orange-section" class="bg-[#f8c34f] rounded-lg mx-4 mt-8 mb-8 relative transition-all duration-300">
        {{-- Settings Submenu (Yellow area that expands upward, hidden by default) --}}
        <div id="settings-submenu" class="bg-[#f8c34f] overflow-hidden transition-all duration-300 ease-in-out rounded-t-lg" style="max-height: 0px;">
            <div id="settings-submenu-content" class="px-6 py-4 space-y-3">
                {{-- Notifications Button --}}
                <a href="{{ route('settings.notifications') }}" 
                   class="block w-full bg-[#e54a2a] text-white font-bold uppercase text-sm py-3 px-4 rounded-lg hover:bg-[#d43e20] transition-colors text-center">
                    NOTIFICAÇÕES
                </a>
                
                {{-- Passwords Button --}}
                <a href="{{ route('settings.password') }}" 
                   class="block w-full bg-[#e54a2a] text-white font-bold uppercase text-sm py-3 px-4 rounded-lg hover:bg-[#d43e20] transition-colors text-center">
                    SENHAS
                </a>
                
                {{-- Logout Button --}}
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" 
                            class="block w-full bg-[#e54a2a] text-white font-bold uppercase text-sm py-3 px-4 rounded-lg hover:bg-[#d43e20] transition-colors">
                        SAIR
                    </button>
                </form>
            </div>
        </div>
        
        {{-- Settings Button (Same width as yellow area, always visible at bottom) --}}
        <button id="settings-toggle" onclick="toggleSettings(event);" 
                class="w-full flex items-center justify-between px-4 py-3 bg-[#e54a2a] text-white font-bold uppercase text-sm hover:bg-[#d43e20] transition-colors rounded-lg relative z-10">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>CONFIGURAÇÕES</span>
            </div>
            <svg id="settings-arrow" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
        </button>
    </div>
</div>

{{-- Minimized Arrow Button --}}
<div id="floating-menu-minimized" class="lg:block fixed left-0 top-[120px] z-[60]">
    <button id="expand-btn" onclick="event.stopPropagation(); toggleMenu(event);" class="bg-[#e54a2a] text-white p-4 rounded-r-lg shadow-2xl hover:bg-[#d43e20] transition-colors cursor-pointer">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>
</div>

<script>
(function() {
    const container = document.getElementById('floating-menu-container');
    const minimized = document.getElementById('floating-menu-minimized');
    const header = document.getElementById('floating-menu-header');
    
    // Load saved state (default to minimized)
    const savedState = localStorage.getItem('floatingMenuState');
    const savedPosition = localStorage.getItem('floatingMenuPosition');
    const isMinimized = savedState !== 'expanded'; // Default to minimized if no saved state
    
    // Adjust main content margin
    const mainContent = document.getElementById('main-content');
    
    if (isMinimized) {
        container.classList.add('hidden');
        container.classList.add('-translate-x-full');
        minimized.classList.remove('hidden');
        if (mainContent) mainContent.style.marginLeft = '0';
        if (savedPosition) {
            const pos = JSON.parse(savedPosition);
            minimized.style.left = pos.x + 'px';
            minimized.style.top = '120px'; // Positioned below navbar
        }
    } else {
        container.classList.remove('hidden');
        container.classList.remove('-translate-x-full');
        minimized.classList.add('hidden');
        if (mainContent && parseInt(container.style.left) <= 0) {
            mainContent.style.marginLeft = '320px';
        }
        if (savedPosition) {
            const pos = JSON.parse(savedPosition);
            container.style.left = pos.x + 'px';
            container.style.top = (pos.y || 120) + 'px';
            if (mainContent && pos.x <= 0) {
                mainContent.style.marginLeft = '320px';
            }
        } else if (mainContent) {
            mainContent.style.marginLeft = '320px';
        }
    }
    
    // Toggle minimize/expand
    window.toggleMenu = function(e) {
        if (e) e.stopPropagation();
        
        const isCurrentlyMinimized = container.classList.contains('hidden') || container.classList.contains('-translate-x-full');
        
        if (isCurrentlyMinimized) {
            // Expand - slide in from left
            const minPos = {
                x: parseInt(minimized.style.left) || 0,
                y: parseInt(minimized.style.top) || 120
            };
            
            container.style.left = minPos.x + 'px';
            container.style.top = minPos.y + 'px';
            container.classList.remove('hidden');
            
            // Adjust main content margin if menu is on the left
            if (mainContent && minPos.x <= 0) {
                mainContent.style.marginLeft = '320px';
            }
            
            // Trigger animation by removing translate class
            setTimeout(() => {
                container.classList.remove('-translate-x-full');
            }, 10);
            
            minimized.classList.add('hidden');
            localStorage.setItem('floatingMenuState', 'expanded');
            localStorage.setItem('floatingMenuPosition', JSON.stringify(minPos));
        } else {
            // Minimize - slide out to left
            const currentPos = {
                x: parseInt(container.style.left) || 0,
                y: 120 // Position minimized button lower
            };
            
            container.classList.add('-translate-x-full');
            
            // Remove main content margin
            if (mainContent && currentPos.x <= 0) {
                mainContent.style.marginLeft = '0';
            }
            
            setTimeout(() => {
                container.classList.add('hidden');
                minimized.classList.remove('hidden');
                minimized.style.left = currentPos.x + 'px';
                minimized.style.top = '120px'; // Positioned below navbar
            }, 300); // Wait for animation to complete
            
            localStorage.setItem('floatingMenuState', 'minimized');
            localStorage.setItem('floatingMenuPosition', JSON.stringify(currentPos));
        }
    };
    
    // Make container draggable
    let isDragging = false;
    let currentX = 0;
    let currentY = 0;
    let initialX;
    let initialY;
    let activeElement = null;
    
    function getPosition(el) {
        const left = parseInt(el.style.left) || 0;
        const top = parseInt(el.style.top) || 0;
        return { left, top };
    }
    
    function dragStart(e) {
        // Check if clicking on header or minimized button
        const target = e.target.closest('#floating-menu-header, #floating-menu-minimized, #expand-btn');
        if (!target) return;
        
        // Don't start drag if clicking on links or buttons (except the expand button)
        if (target.tagName === 'A' || (target.tagName === 'BUTTON' && target.id !== 'expand-btn')) {
            return;
        }
        
        isDragging = true;
        activeElement = container.classList.contains('hidden') ? minimized : container;
        
        const pos = getPosition(activeElement);
        currentX = pos.left;
        currentY = pos.top;
        
        if (e.type === "touchstart") {
            initialX = e.touches[0].clientX - currentX;
            initialY = e.touches[0].clientY - currentY;
        } else {
            initialX = e.clientX - currentX;
            initialY = e.clientY - currentY;
        }
        
        e.preventDefault();
    }
    
    function drag(e) {
        if (!isDragging || !activeElement) return;
        
        e.preventDefault();
        
        if (e.type === "touchmove") {
            currentX = e.touches[0].clientX - initialX;
            currentY = e.touches[0].clientY - initialY;
        } else {
            currentX = e.clientX - initialX;
            currentY = e.clientY - initialY;
        }
        
        // Constrain to viewport
        const maxX = window.innerWidth - (activeElement === container ? 320 : 60);
        const maxY = window.innerHeight - 100;
        currentX = Math.max(0, Math.min(currentX, maxX));
        currentY = Math.max(0, Math.min(currentY, maxY));
        
        activeElement.style.left = currentX + 'px';
        activeElement.style.top = currentY + 'px';
        
        // Sync position to other element
        if (activeElement === container) {
            minimized.style.left = currentX + 'px';
            minimized.style.top = currentY + 'px';
        } else {
            container.style.left = currentX + 'px';
            container.style.top = currentY + 'px';
        }
        
        // Save position
        localStorage.setItem('floatingMenuPosition', JSON.stringify({
            x: currentX,
            y: currentY
        }));
    }
    
    function dragEnd(e) {
        if (isDragging) {
            isDragging = false;
            activeElement = null;
        }
    }
    
    // Add event listeners
    header.addEventListener('mousedown', dragStart);
    header.addEventListener('touchstart', dragStart);
    minimized.addEventListener('mousedown', dragStart);
    minimized.addEventListener('touchstart', dragStart);
    document.addEventListener('mousemove', drag);
    document.addEventListener('touchmove', drag);
    document.addEventListener('mouseup', dragEnd);
    document.addEventListener('touchend', dragEnd);
    
    // Course slider functionality
    const coursesData = @json($coursesData);
    @php
        $initialIndex = 0;
        if ($currentCourse) {
            $foundIndex = $enrolledCourses->search(function($c) use ($currentCourse) { 
                return $c->id === $currentCourse->id; 
            });
            $initialIndex = $foundIndex !== false ? $foundIndex : 0;
        }
    @endphp
    let currentCourseIndex = {{ $initialIndex }};
    const totalCourses = {{ $enrolledCourses->count() }};
    
    // Load saved course index from localStorage
    const savedCourseIndex = localStorage.getItem('selectedCourseIndex');
    if (savedCourseIndex !== null && totalCourses > 1) {
        currentCourseIndex = parseInt(savedCourseIndex);
        if (currentCourseIndex >= totalCourses) currentCourseIndex = 0;
        updateCourseSlider();
    }
    
    function updateCourseSlider() {
        if (totalCourses <= 1) return;
        
        const sliderTrack = document.getElementById('course-slider-track');
        const slider = document.getElementById('course-slider');
        if (!sliderTrack || !slider) return;
        
        const slideWidth = slider.offsetWidth;
        const translateX = -currentCourseIndex * slideWidth;
        sliderTrack.style.transform = `translateX(${translateX}px)`;
        
        // Update progress display
        const currentSlide = sliderTrack.querySelectorAll('.course-slide')[currentCourseIndex];
        if (currentSlide) {
            const progress = currentSlide.dataset.courseProgress;
            const modules = currentSlide.dataset.courseModules;
            
            const progressEl = document.getElementById('course-progress-percent');
            const modulesEl = document.getElementById('course-modules');
            const progressBarEl = document.getElementById('course-progress-bar');
            
            if (progressEl) progressEl.textContent = progress + '%';
            if (modulesEl) modulesEl.textContent = modules + ' módulos';
            if (progressBarEl) progressBarEl.style.width = progress + '%';
        }
        
        localStorage.setItem('selectedCourseIndex', currentCourseIndex);
    }
    
    window.nextCourse = function() {
        if (totalCourses <= 1) return;
        currentCourseIndex = (currentCourseIndex + 1) % totalCourses;
        updateCourseSlider();
    };
    
    window.previousCourse = function() {
        if (totalCourses <= 1) return;
        currentCourseIndex = (currentCourseIndex - 1 + totalCourses) % totalCourses;
        updateCourseSlider();
    };
    
    // Swipe functionality for touch devices
    let touchStartX = 0;
    let touchEndX = 0;
    const slider = document.getElementById('course-slider');
    
    if (slider && totalCourses > 1) {
        slider.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        });
        
        slider.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });
        
        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;
            
            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    // Swipe left - next course
                    nextCourse();
                } else {
                    // Swipe right - previous course
                    previousCourse();
                }
            }
        }
    }
    
    // Click on course card to navigate
    const courseCard = document.getElementById('course-card');
    if (courseCard) {
        courseCard.addEventListener('click', function(e) {
            // Don't navigate if clicking on navigation arrows
            if (e.target.closest('#course-prev') || e.target.closest('#course-next')) {
                return;
            }
            
            // Get current course from slider
            if (totalCourses > 1) {
                const sliderTrack = document.getElementById('course-slider-track');
                if (sliderTrack) {
                    const currentSlide = sliderTrack.querySelectorAll('.course-slide')[currentCourseIndex];
                    if (currentSlide) {
                        const courseSlug = currentSlide.dataset.courseSlug;
                        if (courseSlug) {
                            window.location.href = '/student/course/' + courseSlug;
                        }
                    }
                }
            } else if (totalCourses === 1) {
                // Single course - navigate directly
                const firstCourse = coursesData[0];
                if (firstCourse && firstCourse.slug) {
                    window.location.href = '/student/course/' + firstCourse.slug;
                }
            }
        });
    }
    
    // Prevent navigation when clicking on navigation arrows
    const coursePrev = document.getElementById('course-prev');
    const courseNext = document.getElementById('course-next');
    if (coursePrev) {
        coursePrev.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
    if (courseNext) {
        courseNext.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
    
    // Initialize slider on load
    if (totalCourses > 1) {
        setTimeout(updateCourseSlider, 100);
    }
    
    // Settings toggle functionality
    window.toggleSettings = function(e) {
        if (e) e.stopPropagation();
        
        const submenu = document.getElementById('settings-submenu');
        const arrow = document.getElementById('settings-arrow');
        const orangeSection = document.getElementById('orange-section');
        
        if (!submenu || !arrow) return;
        
        // Check if expanded by looking at computed style
        const computedStyle = window.getComputedStyle(submenu);
        const currentMaxHeight = computedStyle.maxHeight;
        const isExpanded = currentMaxHeight !== '0px' && currentMaxHeight !== 'none';
        
        if (isExpanded) {
            // Collapse - slide up and hide
            submenu.style.maxHeight = '0px';
            arrow.style.transform = 'rotate(0deg)';
        } else {
            // Expand - slide up and show (yellow area expands upward)
            // First, remove max-height to measure actual height
            submenu.style.maxHeight = 'none';
            const height = submenu.scrollHeight;
            
            // Reset to 0 for animation start
            submenu.style.maxHeight = '0px';
            
            // Force reflow
            void submenu.offsetHeight;
            
            // Animate to full height
            requestAnimationFrame(() => {
                submenu.style.maxHeight = height + 'px';
            });
            
            arrow.style.transform = 'rotate(180deg)';
        }
    };
})();
</script>
