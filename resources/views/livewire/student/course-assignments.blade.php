<div class="min-h-screen bg-white">
    <!-- Course Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="w-full px-1 sm:px-2 lg:px-2">
            <div class="py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('student.dashboard') }}" 
                           class="text-gray-400 hover:text-gray-600 transition-colors duration-150">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                        </a>
                        
                        <!-- Course Image -->
                        <div class="flex-shrink-0">
                            <img src="{{ $course->image_url }}" alt="{{ $course->name }}" 
                                 class="w-16 h-16 rounded-lg object-cover">
                        </div>
                        
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
                            <p class="text-gray-600">{{ __('student.assignments') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('student.course.view', $course->id) }}" 
                           class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            {{ __('student.back_to_course') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="w-full py-8 px-1 sm:px-2 lg:px-2">
        <div class="grid grid-cols-1 lg:grid-cols-7 gap-4">
            <!-- Main Content (left) -->
            <div class="lg:col-span-5 order-2 lg:order-1">
                @if($selectedAssignment)
                    <!-- Assignment Details -->
                    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-semibold text-gray-900">{{ $selectedAssignment->title }}</h2>
                            @php $status = $this->getAssignmentStatus($selectedAssignment->id) @endphp
                            @if($status === 'graded')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    {{ __('student.graded') }}
                                </span>
                            @elseif($status === 'submitted')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                    {{ __('student.submitted') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                    {{ __('student.not_started') }}
                                </span>
                            @endif
                        </div>

                        @if($selectedAssignment->description)
                            <div class="mb-6">
                                <h3 class="text-sm font-medium text-gray-900 mb-2">{{ __('student.description') }}</h3>
                                <div class="prose max-w-none text-sm text-gray-700">
                                    {!! nl2br(e($selectedAssignment->description)) !!}
                                </div>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            @if($selectedAssignment->due_date)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">{{ __('student.due_date') }}</h4>
                                    <p class="text-sm text-gray-600">{{ $selectedAssignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</p>
                                </div>
                            @endif
                            <div>
                                <h4 class="text-sm font-medium text-gray-900">{{ __('student.max_grade') }}</h4>
                                <p class="text-sm text-gray-600">{{ $selectedAssignment->max_grade }} {{ __('student.points') }}</p>
                            </div>
                        </div>

                        @php 
                            $grade = $this->getAssignmentGrade($selectedAssignment->id);
                            $submissionDate = $this->getSubmissionDate($selectedAssignment->id);
                        @endphp

                        @if($grade !== null)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <h4 class="text-sm font-medium text-green-800">{{ __('student.grade_received') }}</h4>
                                        <p class="text-sm text-green-700">{{ $grade }}/{{ $selectedAssignment->max_grade }} {{ __('student.points') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($submissionDate)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <h4 class="text-sm font-medium text-blue-800">{{ __('student.submitted_on') }}</h4>
                                        <p class="text-sm text-blue-700">{{ $submissionDate->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y \à\s H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex justify-end">
                            <a href="{{ route('student.assignment.view', $selectedAssignment->id) }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                {{ __('student.view_assignment') }}
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Submissions Overview Table -->
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('student.submissions_overview') }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ __('student.submissions_table_description') }}</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('student.assignment') }}
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('student.due_date') }}
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('student.submission_date') }}
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('student.grade') }}
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('student.status') }}
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('student.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($course->assignments as $assignment)
                                    @php 
                                        $status = $this->getAssignmentStatus($assignment->id);
                                        $grade = $this->getAssignmentGrade($assignment->id);
                                        $submissionDate = $this->getSubmissionDate($assignment->id);
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $assignment->title }}</div>
                                            @if($assignment->lesson)
                                                <div class="text-sm text-gray-500">{{ $assignment->lesson->title }}</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            @if($assignment->due_date)
                                                {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d/m/Y') }}
                                            @else
                                                <span class="text-gray-400">{{ __('student.no_due_date') }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            @if($submissionDate)
                                                {{ $submissionDate->locale('pt_BR')->translatedFormat('d/m/Y H:i') }}
                                            @else
                                                <span class="text-gray-400">{{ __('student.not_submitted') }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            @if($grade !== null)
                                                <span class="font-medium">{{ $grade }}/{{ $assignment->max_grade }}</span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($status === 'graded')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    {{ __('student.graded') }}
                                                </span>
                                            @elseif($status === 'submitted')
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    {{ __('student.submitted') }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ __('student.not_started') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('student.assignment.view', $assignment->id) }}" 
                                               class="text-blue-600 hover:text-blue-900">
                                                {{ __('student.view') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                            {{ __('student.no_assignments_available') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Assignments List (right) -->
            <div class="lg:col-span-2 order-1 lg:order-2">
                <div class="bg-white rounded-lg shadow-sm p-3 h-fit">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3">{{ __('student.course_content') }}</h3>
                    
                    <!-- Professor Information -->
                    <div class="mb-4 pb-4 border-b border-gray-200">
                        <h4 class="text-xs font-medium text-gray-900 mb-2">{{ __('student.course_instructor') }}</h4>
                        @if($course->isModular())
                            <!-- Modular Course - Show all professors -->
                            <div class="space-y-2">
                                @foreach($course->professors as $professor)
                                    <div class="flex items-center space-x-2">
                                        <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs font-medium text-gray-600">
                                            {{ substr($professor->name, 0, 1) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-medium text-gray-900 truncate">{{ $professor->name }}</div>
                                            <div class="text-xs text-gray-500 truncate">{{ $professor->email }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <!-- Single Course - Show first professor -->
                            @if($course->professors->count() > 0)
                                @php $professor = $course->professors->first() @endphp
                                <div class="flex items-center space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs font-medium text-gray-600">
                                        {{ substr($professor->name, 0, 1) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-xs font-medium text-gray-900 truncate">{{ $professor->name }}</div>
                                        <div class="text-xs text-gray-500 truncate">{{ $professor->email }}</div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- Navigation Tabs -->
                    <div class="flex mb-4">
                        <a href="{{ route('student.course.view', $course->id) }}" 
                           class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 text-gray-600 hover:text-gray-900 text-center">
                            {{ __('student.lessons') }}
                        </a>
                        <button class="flex-1 py-2 px-3 text-sm font-medium rounded-md transition-colors duration-150 bg-white text-blue-600 shadow-sm">
                            {{ __('student.assignments') }}
                        </button>
                    </div>

                    <!-- Assignments List -->
                    <div class="space-y-1">
                        @forelse($course->assignments as $assignment)
                            <button wire:click="selectAssignment({{ $assignment->id }})" 
                                    class="w-full text-left p-3 rounded-lg border transition-colors duration-150 {{ $selectedAssignment && $selectedAssignment->id === $assignment->id ? 'border-blue-300 bg-blue-50' : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50' }} block group">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 min-w-0">
                                        <div class="text-sm font-medium text-gray-900 truncate">{{ $assignment->title }}</div>
                                        @if($assignment->due_date)
                                            <p class="text-xs text-gray-500 mt-1">{{ __('student.due') }}: {{ $assignment->due_date->locale('pt_BR')->translatedFormat('d \d\e M \d\e Y') }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        @php $status = $this->getAssignmentStatus($assignment->id) @endphp
                                        @if($status === 'graded')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ __('student.graded') }}
                                            </span>
                                        @elseif($status === 'submitted')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                {{ __('student.submitted') }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ __('student.not_started') }}
                                            </span>
                                        @endif
                                        <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-colors duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                </div>
                            </button>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-4">{{ __('student.no_assignments_available') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
