@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <style>
            /* Simple layout fix - just ensure main content is visible */
            [data-flux-main] {
                flex: 1;
                min-height: 100vh;
                width: auto;
                overflow: visible;
            }
            
            /* Sidebar stays sticky */
            [data-flux-sidebar] {
                position: sticky;
                top: 0;
                height: 100vh;
                overflow-y: auto;
            }
            
            /* Allow dropdowns to overflow sidebar */
            [data-flux-sidebar] [data-flux-dropdown] {
                position: relative;
            }
            
            [data-flux-sidebar] [popover] {
                position: fixed;
            }
        </style>
    </head>
    <body class="min-h-screen bg-white">
        <div id="fb-root"></div>
        <script>
            window.fbAsyncInit = function() {
                var appId = "{{ config('services.facebook.app_id') }}";
                if (window.FB && window.FB.init) {
                    FB.init({ appId: appId || undefined, xfbml: true, version: 'v24.0' });
                }
            };
            (function(d, s, id) {
                var js, fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s); js.id = id; js.async = true; js.defer = true; js.crossOrigin = 'anonymous';
                var locale = "{{ app()->getLocale() === 'pt_BR' ? 'pt_BR' : 'en_US' }}";
                var appId = "{{ config('services.facebook.app_id') }}";
                js.src = 'https://connect.facebook.net/' + locale + '/sdk.js#xfbml=1&version=v24.0' + (appId ? '&appId=' + appId : '');
                fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));
            (function(){
                function parseIfNeeded(){ if (window.FB && window.FB.XFBML) { FB.XFBML.parse(); } }
                var observer = new MutationObserver(function(mutations){
                    for (var i=0;i<mutations.length;i++){
                        var added = mutations[i].addedNodes;
                        for (var j=0;j<added.length;j++){
                            var n = added[j];
                            if (n.nodeType === 1 && (n.classList && n.classList.contains('fb-comments') || (n.querySelector && n.querySelector('.fb-comments')))){
                                parseIfNeeded();
                                return;
                            }
                        }
                    }
                });
                observer.observe(document.body, { childList: true, subtree: true });
                document.addEventListener('livewire:navigated', parseIfNeeded);
            })();
        </script>
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isProfessor() ? route('professor.dashboard') : route('student.dashboard')) }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
                {{-- <span class="text-lg font-semibold">{{ __('ui.navigation.app_name') }}</span> --}}
            </a>

            <div class="flex-1 flex flex-col">
                <flux:navlist variant="outline" class="flex-1">
                @if(auth()->user()->isAdmin())
                    <flux:navlist.group :heading="__('ui.navigation.administration')" class="grid">
                        <flux:navlist.item icon="chart-bar" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>{{ __('admin.system_overview') }}</flux:navlist.item>
                        <flux:navlist.item icon="users" :href="route('admin.users')" :current="request()->routeIs('admin.users')" wire:navigate>{{ __('admin.user_management') }}</flux:navlist.item>
                        <flux:navlist.item icon="academic-cap" :href="route('admin.courses')" :current="request()->routeIs('admin.courses')" wire:navigate>{{ __('admin.course_management') }}</flux:navlist.item>
                        <flux:navlist.item icon="clipboard-document-check" :href="route('admin.teachers-grading-history')" :current="request()->routeIs('admin.teachers-grading-history')" wire:navigate>{{ __('admin.teachers_grading_history') }}</flux:navlist.item>
                        <flux:navlist.item icon="film" :href="route('admin.student-activity-history')" :current="request()->routeIs('admin.student-activity-history')" wire:navigate>{{ __('admin.student_activity_history') }}</flux:navlist.item>
                        <flux:navlist.item icon="bell" :href="route('admin.notification-log')" :current="request()->routeIs('admin.notification-log')" wire:navigate>{{ __('admin.notification_log') }}</flux:navlist.item>
                        
                        <!-- User Role Filters -->
                        <div class="mt-2 pl-2 text-[11px] uppercase tracking-wide text-gray-500">{{ __('admin.user_filters') }}</div>
                        <flux:navlist.item icon="shield-check" :href="route('admin.users', ['role' => 'admin'])" :current="request()->routeIs('admin.users') && request()->get('role') === 'admin'" wire:navigate class="pl-8 text-sm">{{ __('admin.administrators') }}</flux:navlist.item>
                        <flux:navlist.item icon="academic-cap" :href="route('admin.users', ['role' => 'professor'])" :current="request()->routeIs('admin.users') && request()->get('role') === 'professor'" wire:navigate class="pl-8 text-sm">{{ __('admin.professors') }}</flux:navlist.item>
                        <flux:navlist.item icon="user-group" :href="route('admin.users', ['role' => 'student'])" :current="request()->routeIs('admin.users') && request()->get('role') === 'student'" wire:navigate class="pl-8 text-sm">{{ __('admin.students') }}</flux:navlist.item>
                        
                        @php
                            $recentAdminCourses = \App\Models\Course::orderBy('updated_at', 'desc')->limit(5)->get();
                        @endphp
                        @if($recentAdminCourses->count() > 0)
                            <div class="mt-2 pl-2 text-[11px] uppercase tracking-wide text-gray-500">{{ __('ui.navigation.recent_courses') }}</div>
                            @foreach($recentAdminCourses as $course)
                                <flux:navlist.item 
                                    icon="sparkles" 
                                    :href="route('admin.course.management', $course)" 
                                    wire:navigate
                                    class="pl-8 text-sm"
                                >
                                    <span class="flex items-center justify-between w-full">
                                        <span>{{ Str::limit($course->name, 22) }}</span>
                                        <span class="text-[11px] text-gray-500">{{ $course->updated_at?->diffForHumans() }}</span>
                                    </span>
                                </flux:navlist.item>
                            @endforeach
                        @endif
                    </flux:navlist.group>
                @endif
                
                @if(auth()->user()->isProfessor())
                    <flux:navlist.group :heading="__('ui.navigation.teaching')" class="grid">
                        <flux:navlist.item icon="academic-cap" :href="route('professor.dashboard')" :current="request()->routeIs('professor.dashboard')" wire:navigate>{{ __('professor.my_courses') }}</flux:navlist.item>
                        <flux:navlist.item icon="clipboard-document-check" :href="route('professor.submissions-to-correct')" :current="request()->routeIs('professor.submissions-to-correct')" wire:navigate>{{ __('professor.submissions_to_correct') }}</flux:navlist.item>
                        <flux:navlist.item icon="clock" :href="route('professor.submission-history')" :current="request()->routeIs('professor.submission-history')" wire:navigate>{{ __('professor.submission_history') }}</flux:navlist.item>
                        {{-- <flux:navlist.item icon="users" :href="route('professor.student-tracking')" :current="request()->routeIs('professor.student-tracking')" wire:navigate>{{ __('professor.student_tracking') }}</flux:navlist.item> --}}

                        @php
                            $recentTeachingCourses = auth()->user()->teachingCourses()->orderBy('updated_at', 'desc')->limit(5)->get();
                        @endphp
                        @if($recentTeachingCourses->count() > 0)
                            <div class="mt-2 pl-2 text-[11px] uppercase tracking-wide text-gray-500">{{ __('ui.navigation.recent_courses') }}</div>
                            @foreach($recentTeachingCourses as $course)
                                <flux:navlist.item 
                                    icon="bookmark-square" 
                                    :href="route('professor.course.management', $course)" 
                                    wire:navigate
                                    class="pl-8 text-sm"
                                >
                                    <span class="flex items-center justify-between w-full">
                                        <span>{{ Str::limit($course->name, 22) }}</span>
                                        <span class="text-[11px] text-gray-500">{{ $course->updated_at?->diffForHumans() }}</span>
                                    </span>
                                </flux:navlist.item>
                            @endforeach
                        @endif
                    </flux:navlist.group>
                @endif
                
                @if(auth()->user()->isStudent())
                    <flux:navlist.group :heading="__('ui.navigation.learning')" class="grid">
                        <flux:navlist.item icon="book-open" :href="route('student.dashboard')" :current="request()->routeIs('student.*')" wire:navigate>{{ __('student.dashboard') }}</flux:navlist.item>
                        
                        @php
                            $enrolledCourses = auth()->user()->enrolledCourses()->orderBy('name')->limit(5)->get();
                        @endphp
                        
                        @if($enrolledCourses->count() > 0)
                            @foreach($enrolledCourses as $course)
                                <flux:navlist.item 
                                    icon="academic-cap" 
                                    :href="route('student.course.view', $course)" 
                                    :current="request()->routeIs('student.course.view') && optional(request()->route('course'))->is($course)"
                                    wire:navigate
                                    class="pl-8 text-sm">
                                    {{ Str::limit($course->name, 20) }}
                                </flux:navlist.item>
                            @endforeach
                            
                            @if(auth()->user()->enrolledCourses()->count() > 5)
                                <flux:navlist.item 
                                    icon="ellipsis-horizontal" 
                                    :href="route('student.dashboard')" 
                                    wire:navigate
                                    class="pl-8 text-sm text-gray-500">
                                    +{{ auth()->user()->enrolledCourses()->count() - 5 }} {{ __('student.more') }}
                                </flux:navlist.item>
                            @endif
                        @else
                            <flux:navlist.item icon="information-circle" class="pl-8 text-sm text-gray-500">
                                {{ __('student.no_courses_enrolled') }}
                            </flux:navlist.item>
                        @endif
                    </flux:navlist.group>
                @endif
                </flux:navlist>
            </div>

            <!-- Language Switcher -->
            {{-- <div class="px-3 py-2">
                <x-language-switcher />
            </div> --}}

            {{-- <flux:navlist variant="outline">
                <flux:navlist.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                {{ __('ui.navigation.repository') }}
                </flux:navlist.item>

                <flux:navlist.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                {{ __('ui.navigation.documentation') }}
                </flux:navlist.item>
            </flux:navlist> --}}

            <!-- Desktop User Menu -->
            <div class="mt-auto px-3 py-2 hidden lg:block flex-shrink-0" style="overflow: visible; position: relative; z-index: 10;">
                <flux:dropdown position="bottom" align="start">
                @if(auth()->user()->hasAvatar())
                    <flux:profile
                        circle
                        :name="auth()->user()->name"
                        avatar="{{ auth()->user()->avatar_url }}"
                        size="sm" 
                        icon:trailing="chevrons-up-down"
                        class="cursor-pointer shrink-0 rounded-lg"
                    />
                @else
                    <flux:profile
                        :name="auth()->user()->name"
                        :initials="auth()->user()->initials()"
                        icon:trailing="chevrons-up-down"
                        class="cursor-pointer"
                    />
                @endif

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <x-avatar :user="auth()->user()" size="sm" class="shrink-0 rounded-lg" />
                                
                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>  
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('settings.settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
            </div>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                @if(auth()->user()->hasAvatar())
                    <flux:profile
                        class="cursor-pointer"
                        avatar="{{ auth()->user()->avatar_url }}"
                    />
                @else
                    <flux:profile
                        class="cursor-pointer"
                        :initials="auth()->user()->initials()"
                    />
                @endif

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <x-avatar :user="auth()->user()" size="sm" class="shrink-0 rounded-lg" />
                
                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('settings.settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
        @livewireScripts
        
        {{-- Fallback to CDN if local route fails (production server issue) --}}
        @if(app()->environment('production'))
        <script>
            (function() {
                function loadLivewireFromCDN() {
                    if (typeof window.Livewire === 'undefined') {
                        console.warn('Livewire not loaded from local route, trying CDN fallback...');
                        var script = document.createElement('script');
                        script.type = 'text/javascript';
                        script.src = 'https://unpkg.com/livewire@3.6.4/dist/livewire.min.js';
                        script.crossOrigin = 'anonymous';
                        script.onerror = function() {
                            console.error('Failed to load Livewire from CDN. Please check server configuration.');
                        };
                        script.onload = function() {
                            console.log('Livewire loaded successfully from CDN fallback');
                            if (window.Livewire && typeof window.Livewire.start === 'function') {
                                window.Livewire.start();
                            }
                        };
                        document.head.appendChild(script);
                    }
                }
                
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        setTimeout(loadLivewireFromCDN, 1000);
                    });
                } else {
                    setTimeout(loadLivewireFromCDN, 1000);
                }
            })();
        </script>
        @endif
        
        <script>
            // Force sidebar to full height after page load
            document.addEventListener('DOMContentLoaded', function() {
                function setSidebarHeight() {
                    const sidebar = document.querySelector('[data-flux-sidebar]');
                    
                    if (sidebar) {
                        // Set full viewport height for sidebar only
                        const vh = Math.max(document.documentElement.clientHeight || 0, window.innerHeight || 0);
                        sidebar.style.height = vh + 'px';
                        sidebar.style.minHeight = vh + 'px';
                        sidebar.style.maxHeight = vh + 'px';
                        
                        console.log('Sidebar height set to:', vh + 'px');
                        
                        // Ensure main content can scroll and grow
                        const mainContent = document.querySelector('[data-flux-main]');
                        if (mainContent) {
                            mainContent.style.height = 'auto';
                            mainContent.style.minHeight = vh + 'px';
                            mainContent.style.maxHeight = 'none';
                            mainContent.style.overflow = 'visible';
                            mainContent.style.position = 'relative';
                        }
                        
                        // Ensure body can scroll
                        document.body.style.height = 'auto';
                        document.body.style.minHeight = '100vh';
                        document.body.style.overflow = 'visible';
                    }
                }
                
                // Set height immediately
                setSidebarHeight();
                
                // Set height again after a short delay to ensure everything is loaded
                setTimeout(setSidebarHeight, 100);
                
                // Set height on window resize
                window.addEventListener('resize', setSidebarHeight);
                
                // Set height when Livewire updates (for dynamic content)
                document.addEventListener('livewire:navigated', setSidebarHeight);
            });
        </script>
        
        <!-- VLibras Widget -->
        <div vw class="enabled">
            <div vw-access-button class="active"></div>
            <div vw-plugin-wrapper>
                <div class="vw-plugin-top-wrapper"></div>
            </div>
        </div>
        <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Wait for VLibras to be available
                function initVLibras() {
                    if (window.VLibras && window.VLibras.Widget) {
                        try {
                            new window.VLibras.Widget();
                        } catch (error) {
                            console.warn('VLibras initialization failed:', error);
                        }
                    } else {
                        // Retry after a short delay
                        setTimeout(initVLibras, 100);
                    }
                }
                
                // Start initialization
                initVLibras();
            });
        </script>
    </body>
</html>
