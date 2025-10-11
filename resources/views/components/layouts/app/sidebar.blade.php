<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <style>
            /* Ensure body can scroll */
            html, body {
                height: auto !important;
                min-height: 100vh !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow-x: hidden;
            }
            
            /* Override Flux grid layout */
            *:has(>[data-flux-main]) {
                min-height: 100vh !important;
                display: flex !important;
                flex-direction: row !important;
                align-items: flex-start !important;
            }
            
            /* Sidebar full height and sticky */
            [data-flux-sidebar] {
                height: 100vh !important;
                min-height: 100vh !important;
                max-height: 100vh !important;
                position: sticky !important;
                top: 0 !important;
                display: flex !important;
                flex-direction: column !important;
                flex-shrink: 0 !important;
                overflow-y: auto !important;
            }
            
            /* Main content area - can grow and scroll */
            [data-flux-main] {
                flex: 1 !important;
                min-height: 100vh !important;
                height: auto !important;
                overflow: visible !important;
            }
            
            /* Ensure flex layout works properly */
            [data-flux-sidebar] > * {
                flex-shrink: 0;
            }
            
            [data-flux-sidebar] .flex-1 {
                flex: 1 1 auto !important;
                min-height: 0;
                overflow-y: auto !important;
            }
            
            /* Force remove any grid constraints */
            [data-flux-sidebar] {
                grid-area: unset !important;
            }
        </style>
    </head>
    <body class="min-h-screen bg-white h-screen">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 flex flex-col h-screen">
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
                        
                        <!-- User Role Filters -->
                        <div class="mt-2 pl-2 text-[11px] uppercase tracking-wide text-gray-500">{{ __('admin.user_filters') }}</div>
                        <flux:navlist.item icon="shield-check" :href="route('admin.users', ['role' => 'admin'])" :current="request()->routeIs('admin.users') && request()->get('role') === 'admin'" wire:navigate class="pl-8 text-sm">{{ __('admin.administrators') }}</flux:navlist.item>
                        <flux:navlist.item icon="academic-cap" :href="route('admin.users', ['role' => 'professor'])" :current="request()->routeIs('admin.users') && request()->get('role') === 'professor'" wire:navigate class="pl-8 text-sm">{{ __('admin.professors') }}</flux:navlist.item>
                        <flux:navlist.item icon="user-group" :href="route('admin.users', ['role' => 'student'])" :current="request()->routeIs('admin.users') && request()->get('role') === 'student'" wire:navigate class="pl-8 text-sm">{{ __('admin.students') }}</flux:navlist.item>
                        
                        <flux:navlist.item icon="academic-cap" :href="route('admin.courses')" :current="request()->routeIs('admin.courses')" wire:navigate>{{ __('admin.course_management') }}</flux:navlist.item>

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
                                    :href="route('student.course.view', ['courseId' => $course->id])" 
                                    :current="request()->routeIs('student.course.view') && request()->route('courseId') == $course->id"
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
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                @if(auth()->user()->hasAvatar())
                    <flux:profile
                        circle
                        :name="auth()->user()->name"
                        avatar="{{ auth()->user()->avatar_url }}"
                        size="sm" 
                        icon:trailing="chevrons-up-down"
                        class="shrink-0 rounded-lg"
                    />
                @else
                    <flux:profile
                        :name="auth()->user()->name"
                        :initials="auth()->user()->initials()"
                        icon:trailing="chevrons-up-down"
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
