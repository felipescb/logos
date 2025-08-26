<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isProfessor() ? route('professor.dashboard') : route('student.dashboard')) }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo />
                <span class="text-lg font-semibold">{{ __('ui.navigation.app_name') }}</span>
            </a>

            <flux:navlist variant="outline">
                @if(auth()->user()->isAdmin())
                    <flux:navlist.group :heading="__('ui.navigation.administration')" class="grid">
                        <flux:navlist.item icon="chart-bar" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>{{ __('admin.system_overview') }}</flux:navlist.item>
                        <flux:navlist.item icon="users" :href="route('admin.users')" :current="request()->routeIs('admin.users')" wire:navigate>{{ __('admin.user_management') }}</flux:navlist.item>
                        <flux:navlist.item icon="academic-cap" :href="route('admin.courses')" :current="request()->routeIs('admin.courses')" wire:navigate>{{ __('admin.course_management') }}</flux:navlist.item>
                    </flux:navlist.group>
                @endif
                
                @if(auth()->user()->isProfessor())
                    <flux:navlist.group :heading="__('ui.navigation.teaching')" class="grid">
                        <flux:navlist.item icon="academic-cap" :href="route('professor.dashboard')" :current="request()->routeIs('professor.dashboard')" wire:navigate>{{ __('professor.my_courses') }}</flux:navlist.item>
                        {{-- <flux:navlist.item icon="users" :href="route('professor.student-tracking')" :current="request()->routeIs('professor.student-tracking')" wire:navigate>{{ __('professor.student_tracking') }}</flux:navlist.item> --}}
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

            <flux:spacer />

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
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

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
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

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
    </body>
</html>
