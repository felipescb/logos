<x-layouts.professor-dashboard :title="__('professor.submissions_to_correct')">
    <div class="mx-auto w-full max-w-7xl px-4 py-8 md:px-8">
        @livewire('professor.submissions-to-correct', ['variant' => 'new'])
    </div>
</x-layouts.professor-dashboard>
