<x-layouts.admin-dashboard :title="__('admin.admin_dashboard')">
    <div class="mx-auto max-w-7xl px-4 py-8 md:px-8">

        {{-- Quick Navigation Cards — orange bg, white buttons, yellow on hover --}}
        <div class="rounded-2xl bg-[#f0552a] p-6 md:p-10 mb-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                <a href="{{ route('admin.system-overview') }}"
                   class="group flex items-center justify-center rounded-xl bg-white px-4 py-6 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:text-[#2a2320] hover:scale-[1.03]">
                    <span class="text-sm md:text-base leading-tight">{{ __('admin.system_overview') }}</span>
                </a>
                <a href="{{ route('admin.users') }}"
                   class="group flex items-center justify-center rounded-xl bg-white px-4 py-6 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:text-[#2a2320] hover:scale-[1.03]">
                    <span class="text-sm md:text-base leading-tight">{{ __('admin.user_management') }}</span>
                </a>
                <a href="{{ route('admin.courses') }}"
                   class="group flex items-center justify-center rounded-xl bg-white px-4 py-6 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:text-[#2a2320] hover:scale-[1.03]">
                    <span class="text-sm md:text-base leading-tight">{{ __('admin.course_management') }}</span>
                </a>
                <a href="{{ route('admin.teachers-grading-history') }}"
                   class="group flex items-center justify-center rounded-xl bg-white px-4 py-6 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:text-[#2a2320] hover:scale-[1.03]">
                    <span class="text-sm md:text-base leading-tight">{{ __('admin.teachers_grading_history') }}</span>
                </a>
                <a href="{{ route('admin.student-activity-history') }}"
                   class="group flex items-center justify-center rounded-xl bg-white px-4 py-6 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:text-[#2a2320] hover:scale-[1.03]">
                    <span class="text-sm md:text-base leading-tight">{{ __('admin.student_activity_history') }}</span>
                </a>
                <a href="{{ route('admin.notification-log') }}"
                   class="group flex items-center justify-center rounded-xl bg-white px-4 py-6 text-center font-bold uppercase text-[#2a2320] shadow transition-all hover:bg-[#f8c34f] hover:text-[#2a2320] hover:scale-[1.03]">
                    <span class="text-sm md:text-base leading-tight">{{ __('admin.notification_log') }}</span>
                </a>
            </div>
        </div>

        {{-- Role Filter Cards — yellow bg, big orange buttons, yellow icons, label inside --}}
        <div class="rounded-2xl bg-[#f8c34f] p-6 md:p-10 mb-10">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 md:gap-8 justify-items-center">
                <a href="{{ route('admin.users', ['role' => 'admin']) }}"
                   class="group flex flex-col items-center justify-center rounded-2xl bg-[#e54a2a] p-6 w-full max-w-[200px] aspect-square shadow-lg transition-all hover:shadow-2xl hover:bg-[#d43e20] hover:scale-105">
                    <svg class="h-16 w-16 md:h-20 md:w-20 text-[#f8c34f] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 010 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 010-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="text-xs md:text-sm font-bold uppercase tracking-wide text-[#f8c34f] text-center">{{ __('admin.administrators') }}</span>
                </a>

                <a href="{{ route('admin.users', ['role' => 'professor']) }}"
                   class="group flex flex-col items-center justify-center rounded-2xl bg-[#e54a2a] p-6 w-full max-w-[200px] aspect-square shadow-lg transition-all hover:shadow-2xl hover:bg-[#d43e20] hover:scale-105">
                    <svg class="h-16 w-16 md:h-20 md:w-20 text-[#f8c34f] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                    </svg>
                    <span class="text-xs md:text-sm font-bold uppercase tracking-wide text-[#f8c34f] text-center">{{ __('admin.professors') }}</span>
                </a>

                <a href="{{ route('admin.users', ['role' => 'student']) }}"
                   class="group flex flex-col items-center justify-center rounded-2xl bg-[#e54a2a] p-6 w-full max-w-[200px] aspect-square shadow-lg transition-all hover:shadow-2xl hover:bg-[#d43e20] hover:scale-105">
                    <svg class="h-16 w-16 md:h-20 md:w-20 text-[#f8c34f] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                    </svg>
                    <span class="text-xs md:text-sm font-bold uppercase tracking-wide text-[#f8c34f] text-center">{{ __('admin.students') }}</span>
                </a>
            </div>
        </div>

        {{-- Courses Section (Yellow/Golden) --}}
        @livewire('admin.admin-courses-panel')

    </div>
</x-layouts.admin-dashboard>
