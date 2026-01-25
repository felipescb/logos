<x-layouts.student-dashboard :title="__('student.student_dashboard')">
    <div class="mx-auto max-w-6xl px-4 py-8 md:px-8">
        {{-- Greeting --}}
        <div class="mb-8">
            <h1 class="text-4xl font-bold uppercase mb-2">Oiá, {{ auth()->user()->name }}!</h1>
            <h2 class="text-2xl font-semibold text-white/80">Meus cursos</h2>
        </div>

        {{-- Course Card --}}
        @livewire('student.student-dashboard')
    </div>
</x-layouts.student-dashboard>
