@php
    $displayTimezone = config('app.display_timezone', 'America/Sao_Paulo');
    $formattedCreatedAt = $user->created_at->timezone($displayTimezone)->format('d/m/Y H:i');
    $formattedUpdatedAt = $user->updated_at->timezone($displayTimezone)->format('d/m/Y H:i');

    $basicDetails = [
        ['label' => __('admin.name'), 'value' => $user->name],
        ['label' => __('admin.email'), 'value' => $user->email],
        ['label' => __('admin.role'), 'value' => __('admin.roles.' . $user->role)],
        ['label' => __('admin.created_at'), 'value' => $formattedCreatedAt],
        ['label' => __('admin.last_updated'), 'value' => $formattedUpdatedAt],
    ];

    $personalDetails = array_filter([
        ['label' => __('admin.full_name'), 'value' => $user->full_name],
        ['label' => __('admin.social_name'), 'value' => $user->social_name],
        ['label' => __('admin.cpf'), 'value' => $user->cpf],
        ['label' => __('admin.birth_date'), 'value' => $user->birth_date?->format('d/m/Y')],
        ['label' => __('admin.phone'), 'value' => $user->phone],
    ], fn (array $detail): bool => filled($detail['value']));

    $universityDetails = array_filter([
        ['label' => __('admin.university'), 'value' => $user->university],
        ['label' => __('admin.course'), 'value' => $user->course],
        ['label' => __('admin.university_function'), 'value' => $user->university_function ? __('admin.functions.' . $user->university_function) : null],
        ['label' => __('admin.education_level'), 'value' => $user->education_level ? __('admin.education_levels.' . $user->education_level) : null],
    ], fn (array $detail): bool => filled($detail['value']));

    $statistics = [];
    $enrolledCourses = $user->isStudent()
        ? $user->enrolledCourses()->withCount(['lessons', 'assignments'])->orderBy('name')->get()
        : collect();
    $teachingCourses = collect();

    if ($user->isProfessor()) {
        $directTeachingCourses = $user->teachingCourses()->withCount(['lessons', 'assignments'])->orderBy('name')->get();
        $moduleTeachingCourses = \App\Models\Course::query()
            ->whereHas('modules.professors', fn ($query) => $query->where('users.id', $user->id))
            ->withCount(['lessons', 'assignments'])
            ->orderBy('name')
            ->get();

        $teachingCourses = $directTeachingCourses
            ->merge($moduleTeachingCourses)
            ->unique('id')
            ->sortBy('name')
            ->values();
    }

    $submittedTasks = $user->submissions()
        ->with(['assignment.course'])
        ->orderByDesc('submitted_at')
        ->orderByDesc('created_at')
        ->get();
    $deleteImpact = [
        ['label' => __('admin.enrolled_courses'), 'value' => $enrolledCourses->count()],
        ['label' => __('admin.teaching_courses'), 'value' => $teachingCourses->count()],
        ['label' => __('admin.submitted_assignments'), 'value' => $submittedTasks->count()],
        ['label' => __('admin.completed_lessons'), 'value' => $user->lessonProgress()->where('is_completed', true)->count()],
    ];
    $currentAdmin = auth()->user();
    $canImpersonateTarget = $currentAdmin?->canImpersonateUsers()
        && ! session()->has('impersonator_id')
        && $currentAdmin->id !== $user->id;
    $canDeleteUser = auth()->id() !== $user->id;

    if ($user->isStudent()) {
        $statistics[] = ['label' => __('admin.enrolled_courses'), 'value' => $user->enrolledCourses()->count()];
        $statistics[] = ['label' => __('admin.completed_lessons'), 'value' => $user->lessonProgress()->where('is_completed', true)->count()];
        $statistics[] = ['label' => __('admin.submitted_assignments'), 'value' => $user->submissions()->count()];
    }

    if ($user->isProfessor()) {
        $statistics[] = ['label' => __('admin.teaching_courses'), 'value' => $user->teachingCourses()->count()];
        $statistics[] = ['label' => __('admin.teaching_modules'), 'value' => $user->teachingModules()->count()];
    }

    $statistics[] = ['label' => __('admin.account_age'), 'value' => $user->created_at->diffForHumans()];
@endphp

<x-layouts.admin-dashboard :title="__('admin.user_profile') . ' - ' . $user->name">
    <div class="mx-auto max-w-7xl px-4 py-8 md:px-8">
        <div class="space-y-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold uppercase text-white">{{ __('admin.user_profile') }}</h1>
                    <p class="mt-2 text-sm md:text-base text-white/70">{{ $user->name }}</p>
                </div>

                <a href="{{ route('admin.users') }}"
                   class="inline-flex w-fit items-center gap-2 rounded-full bg-[#f8c34f] px-5 py-2.5 text-sm font-bold uppercase text-[#2a2320] shadow transition-all hover:scale-[1.02] hover:bg-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    {{ __('admin.back_to_users') }}
                </a>
            </div>

            @if(session()->has('message'))
                <flux:callout variant="success" icon="check-circle">
                    <flux:callout.text>{{ session('message') }}</flux:callout.text>
                </flux:callout>
            @endif

            @if(session()->has('error'))
                <flux:callout variant="danger" icon="x-circle">
                    <flux:callout.text>{{ session('error') }}</flux:callout.text>
                </flux:callout>
            @endif

            <div class="rounded-2xl bg-[#f0552a] p-6 md:p-10">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <div class="space-y-6 lg:col-span-2">
                        <section class="rounded-xl bg-white p-5 shadow md:p-6">
                            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <h2 class="text-lg font-bold uppercase text-[#2a2320]">{{ __('admin.basic_information') }}</h2>
                                <span class="inline-flex w-fit items-center rounded-full bg-[#f8c34f] px-4 py-1.5 text-xs font-bold uppercase text-[#2a2320]">
                                    {{ __('admin.roles.' . $user->role) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                @foreach($basicDetails as $detail)
                                    <div class="rounded-lg border border-black/5 bg-[#f7f3ef] p-4">
                                        <p class="text-xs font-bold uppercase tracking-wide text-[#2a2320]/60">{{ $detail['label'] }}</p>
                                        <p class="mt-1 break-words text-sm font-semibold text-[#2a2320]">{{ $detail['value'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </section>

                        @if($personalDetails)
                            <section class="rounded-xl bg-white p-5 shadow md:p-6">
                                <h2 class="mb-5 text-lg font-bold uppercase text-[#2a2320]">{{ __('admin.personal_information') }}</h2>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    @foreach($personalDetails as $detail)
                                        <div class="rounded-lg border border-black/5 bg-[#f7f3ef] p-4">
                                            <p class="text-xs font-bold uppercase tracking-wide text-[#2a2320]/60">{{ $detail['label'] }}</p>
                                            <p class="mt-1 break-words text-sm font-semibold text-[#2a2320]">{{ $detail['value'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        @endif

                        @if($universityDetails)
                            <section class="rounded-xl bg-white p-5 shadow md:p-6">
                                <h2 class="mb-5 text-lg font-bold uppercase text-[#2a2320]">{{ __('admin.university_information') }}</h2>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    @foreach($universityDetails as $detail)
                                        <div class="rounded-lg border border-black/5 bg-[#f7f3ef] p-4">
                                            <p class="text-xs font-bold uppercase tracking-wide text-[#2a2320]/60">{{ $detail['label'] }}</p>
                                            <p class="mt-1 break-words text-sm font-semibold text-[#2a2320]">{{ $detail['value'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        @endif

                        <section class="rounded-xl bg-white p-5 shadow md:p-6">
                            <h2 class="mb-5 text-lg font-bold uppercase text-[#2a2320]">{{ __('admin.user_courses') }}</h2>

                            <div class="space-y-4">
                                @if($enrolledCourses->isNotEmpty())
                                    <div>
                                        <h3 class="mb-3 text-sm font-bold uppercase tracking-wide text-[#2a2320]/70">{{ __('admin.enrolled_courses') }}</h3>

                                        <div class="space-y-3">
                                            @foreach($enrolledCourses as $course)
                                                <a href="{{ route('admin.course.management', $course) }}"
                                                   class="block rounded-lg border border-black/5 bg-[#f7f3ef] p-4 transition hover:border-[#f8c34f] hover:bg-[#fff7df]">
                                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                                        <div>
                                                            <p class="font-bold text-[#2a2320]">{{ $course->name }}</p>
                                                            <p class="mt-1 text-sm text-[#2a2320]/70">{{ $course->description ?: __('admin.no_description_available') }}</p>
                                                        </div>

                                                        <span class="inline-flex w-fit rounded-full bg-[#f8c34f] px-3 py-1 text-xs font-bold uppercase text-[#2a2320]">
                                                            {{ __('admin.roles.student') }}
                                                        </span>
                                                    </div>

                                                    <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold text-[#2a2320]/70">
                                                        <span>{{ __('admin.lessons') }}: {{ $course->lessons_count }}</span>
                                                        <span>{{ __('admin.assignments') }}: {{ $course->assignments_count }}</span>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if($teachingCourses->isNotEmpty())
                                    <div>
                                        <h3 class="mb-3 text-sm font-bold uppercase tracking-wide text-[#2a2320]/70">{{ __('admin.teaching_courses') }}</h3>

                                        <div class="space-y-3">
                                            @foreach($teachingCourses as $course)
                                                <a href="{{ route('admin.course.management', $course) }}"
                                                   class="block rounded-lg border border-black/5 bg-[#f7f3ef] p-4 transition hover:border-[#f8c34f] hover:bg-[#fff7df]">
                                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                                        <div>
                                                            <p class="font-bold text-[#2a2320]">{{ $course->name }}</p>
                                                            <p class="mt-1 text-sm text-[#2a2320]/70">{{ $course->description ?: __('admin.no_description_available') }}</p>
                                                        </div>

                                                        <span class="inline-flex w-fit rounded-full bg-[#f8c34f] px-3 py-1 text-xs font-bold uppercase text-[#2a2320]">
                                                            {{ __('admin.roles.professor') }}
                                                        </span>
                                                    </div>

                                                    <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold text-[#2a2320]/70">
                                                        <span>{{ __('admin.lessons') }}: {{ $course->lessons_count }}</span>
                                                        <span>{{ __('admin.assignments') }}: {{ $course->assignments_count }}</span>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                @if($enrolledCourses->isEmpty() && $teachingCourses->isEmpty())
                                    <div class="rounded-lg border border-dashed border-[#2a2320]/20 bg-[#f7f3ef] p-5 text-center text-sm font-semibold text-[#2a2320]/70">
                                        {{ __('admin.no_courses_found') }}
                                    </div>
                                @endif
                            </div>
                        </section>

                        <section class="rounded-xl bg-white p-5 shadow md:p-6">
                            <h2 class="mb-5 text-lg font-bold uppercase text-[#2a2320]">{{ __('admin.submitted_tasks') }}</h2>

                            @if($submittedTasks->isNotEmpty())
                                <div class="space-y-3">
                                    @foreach($submittedTasks as $submission)
                                        <div class="rounded-lg border border-black/5 bg-[#f7f3ef] p-4">
                                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                                <div>
                                                    <p class="font-bold text-[#2a2320]">{{ $submission->assignment?->title ?? __('admin.assignment') }}</p>
                                                    <p class="mt-1 text-sm text-[#2a2320]/70">
                                                        {{ __('admin.course') }}:
                                                        {{ $submission->assignment?->course?->name ?? __('admin.not_set') }}
                                                    </p>
                                                </div>

                                                <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-bold uppercase {{ $submission->isGraded() ? 'bg-green-100 text-green-800' : 'bg-[#f8c34f] text-[#2a2320]' }}">
                                                    {{ $submission->isGraded() ? __('admin.graded') : __('admin.pending') }}
                                                </span>
                                            </div>

                                            <div class="mt-3 grid grid-cols-1 gap-3 text-sm sm:grid-cols-3">
                                                <div>
                                                    <p class="text-xs font-bold uppercase tracking-wide text-[#2a2320]/60">{{ __('admin.submitted_at') }}</p>
                                                    <p class="mt-1 font-semibold text-[#2a2320]">
                                                        {{ $submission->submitted_at?->timezone($displayTimezone)->format('d/m/Y H:i') ?? __('admin.not_set') }}
                                                    </p>
                                                </div>

                                                <div>
                                                    <p class="text-xs font-bold uppercase tracking-wide text-[#2a2320]/60">{{ __('admin.grade') }}</p>
                                                    <p class="mt-1 font-semibold text-[#2a2320]">
                                                        @if($submission->isGraded())
                                                            {{ $submission->grade }}/{{ $submission->assignment?->max_grade ?? '-' }}
                                                        @else
                                                            {{ __('admin.pending') }}
                                                        @endif
                                                    </p>
                                                </div>

                                                <div>
                                                    <p class="text-xs font-bold uppercase tracking-wide text-[#2a2320]/60">{{ __('admin.due_date') }}</p>
                                                    <p class="mt-1 font-semibold text-[#2a2320]">
                                                        {{ $submission->assignment?->due_date?->format('d/m/Y') ?? __('admin.not_set') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-lg border border-dashed border-[#2a2320]/20 bg-[#f7f3ef] p-5 text-center text-sm font-semibold text-[#2a2320]/70">
                                    {{ __('admin.no_submitted_tasks') }}
                                </div>
                            @endif
                        </section>
                    </div>

                    <aside class="space-y-6">
                        <section class="rounded-xl bg-white p-6 text-center shadow">
                            <div class="flex justify-center">
                                <x-avatar :user="$user" size="3xl" class="ring-4 ring-[#f8c34f]" />
                            </div>

                            <h3 class="mt-4 text-xl font-bold text-[#2a2320]">{{ $user->name }}</h3>
                            <p class="mt-1 break-words text-sm text-[#2a2320]/70">{{ $user->email }}</p>
                        </section>

                        <section class="rounded-xl bg-[#f8c34f] p-5 shadow">
                            <h3 class="mb-4 text-base font-bold uppercase text-[#2a2320]">{{ __('admin.quick_actions') }}</h3>

                            <div class="space-y-3">
                                <a href="{{ route('admin.users', ['role' => $user->role]) }}"
                                   class="flex w-full items-center justify-center gap-2 rounded-lg bg-white px-4 py-3 text-center text-sm font-bold uppercase text-[#2a2320] shadow transition-all hover:scale-[1.02] hover:bg-[#e54a2a] hover:text-white">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ __('admin.view_similar_users') }}
                                </a>

                                @if($canImpersonateTarget)
                                    <form method="POST" action="{{ route('admin.user.impersonate', $user) }}">
                                        @csrf
                                        <flux:button type="submit" variant="filled" class="w-full justify-center">
                                            {{ __('admin.impersonation_start_button') }}
                                        </flux:button>
                                    </form>
                                @endif
                            </div>
                        </section>

                        <section class="rounded-xl bg-white p-5 shadow">
                            <h3 class="mb-3 text-base font-bold uppercase text-red-700">{{ __('admin.danger_zone') }}</h3>

                            @if($canDeleteUser)
                                <flux:modal.trigger name="confirm-admin-user-deletion">
                                    <flux:button type="button" variant="danger" class="w-full justify-center">
                                        {{ __('admin.delete_user') }}
                                    </flux:button>
                                </flux:modal.trigger>
                            @else
                                <flux:button type="button" variant="danger" class="w-full justify-center" disabled>
                                    {{ __('admin.delete_user') }}
                                </flux:button>
                            @endif

                            @unless($canDeleteUser)
                                <p class="mt-3 text-xs font-semibold text-red-700">{{ __('admin.cannot_delete_own_account') }}</p>
                            @endunless
                        </section>

                        <section class="rounded-xl bg-white p-5 shadow">
                            <h3 class="mb-4 text-base font-bold uppercase text-[#2a2320]">{{ __('admin.statistics') }}</h3>

                            <div class="space-y-3">
                                @foreach($statistics as $statistic)
                                    <div class="flex items-center justify-between gap-4 rounded-lg bg-[#f7f3ef] px-4 py-3">
                                        <span class="text-sm font-semibold text-[#2a2320]/70">{{ $statistic['label'] }}</span>
                                        <span class="text-sm font-bold text-[#2a2320]">{{ $statistic['value'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    </aside>
                </div>
            </div>
        </div>
    </div>

    <flux:modal name="confirm-admin-user-deletion" focusable class="mx-auto w-[calc(100vw-2rem)] max-w-xl">
        <form method="POST" action="{{ route('admin.user.destroy', $user) }}" class="space-y-6">
            @csrf
            @method('DELETE')

            <div>
                <flux:heading size="lg">{{ __('admin.delete_user_modal_title') }}</flux:heading>
                <flux:text class="mt-2">{{ __('admin.delete_user_modal_warning', ['name' => $user->name]) }}</flux:text>
            </div>

            <div class="rounded-xl bg-[#f7f3ef] p-4">
                <h4 class="mb-3 text-sm font-bold uppercase text-[#2a2320]">{{ __('admin.delete_user_modal_impact') }}</h4>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach($deleteImpact as $impact)
                        <div class="flex items-center justify-between rounded-lg bg-white px-4 py-3">
                            <span class="text-sm font-semibold text-[#2a2320]/70">{{ $impact['label'] }}</span>
                            <span class="text-sm font-bold text-[#2a2320]">{{ $impact['value'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <flux:modal.close>
                    <flux:button type="button" variant="filled">{{ __('ui.common.cancel') }}</flux:button>
                </flux:modal.close>

                <flux:button type="submit" variant="danger">{{ __('admin.confirm_soft_delete_user') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</x-layouts.admin-dashboard>
