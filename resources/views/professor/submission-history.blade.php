<x-layouts.professor-dashboard :title="__('professor.submission_history')">
    <div class="mx-auto w-full max-w-7xl px-4 py-8 md:px-8">
        @livewire('professor.submission-history', ['variant' => 'new'])
    </div>
</x-layouts.professor-dashboard>
