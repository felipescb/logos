<?php

namespace App\PowerGrid\Themes;

use PowerComponents\LivewirePowerGrid\Themes\Components;
use PowerComponents\LivewirePowerGrid\Themes\Tailwind as BaseTailwind;

class TailwindApp extends BaseTailwind
{
    protected ?string $parentTheme = BaseTailwind::class;

    /** @return array<string, mixed> */
    public function layout(): array
    {
        return $this->section('layout', fn (Components\Layout $layout) => $layout
            ->card('rounded-lg border border-gray-200 bg-white overflow-visible')
        );
    }

    /** @return array<string, mixed> */
    public function header(): array
    {
        return $this->section('header', fn (Components\Header $header) => $header
            ->searchBox(fn (Components\SearchBox $searchBox) => $searchBox
                ->input('flex items-center ring-1 ring-gray-300 focus:ring-2 focus:ring-blue-500 bg-white text-gray-700 pl-8 pr-3 py-2 placeholder:text-gray-400 w-full md:w-72')
                ->iconSearch('text-gray-400 mr-2 w-5 h-5')
                ->iconClose('text-gray-400')
            )
        );
    }

    /** @return array<string, mixed> */
    public function table(): array
    {
        return $this->section('table', fn (Components\Table $table) => $table
            ->layout(fn (Components\Layout $layout) => $layout
                ->container('overflow-x-auto relative border-t border-gray-200 bg-white')
                ->table('min-w-full w-full bg-white')
                ->thead('shadow-sm rounded-t-lg bg-gray-50')
                ->tr('border-b border-gray-100 hover:bg-gray-50')
                ->theadTr('hover:bg-transparent!')
                ->th('font-semibold px-6 py-3 text-left text-xs text-gray-600 tracking-wider whitespace-nowrap')
                ->tbody('text-gray-900')
                ->td('px-6 py-3 whitespace-nowrap')
            )
        );
    }

    /** @return array<string, mixed> */
    public function footer(): array
    {
        return $this->section('footer', fn (Components\Footer $footer) => $footer
            ->layout(fn (Components\Layout $layout) => $layout
                ->container('md:flex md:flex-row w-full items-center py-3 px-4 border-x border-b rounded-b-lg border-gray-200 bg-white overflow-y-auto relative')
            )
        );
    }

    /** @return array<string, mixed> */
    public function filter(): array
    {
        $inputClasses = 'focus:ring-blue-500 flex rounded-md ring-1 transition ring-gray-300 text-gray-700 bg-white placeholder:text-gray-400 w-full border-0 py-1.5 px-2 focus:outline-none sm:text-sm';
        $selectClasses = 'appearance-none focus:ring-blue-500 flex rounded-md ring-1 transition ring-gray-300 text-gray-700 bg-white placeholder:text-gray-400 w-full border-0 py-1.5 px-2 focus:outline-none sm:text-sm';

        return [
            'filter' => (new Components\Filter)
                ->boolean(fn (Components\Component $component) => $component->select($selectClasses))
                ->select(fn (Components\Component $component) => $component->select($selectClasses))
                ->number(fn (Components\Component $component) => $component->input('w-full min-w-[5rem] block '.$inputClasses))
                ->datePicker(fn (Components\Component $component) => $component->input('flatpickr flatpickr-input '.$inputClasses))
                ->inputText(fn (Components\Component $component) => $component
                    ->select($selectClasses)
                    ->input($inputClasses)
                )
                ->input($inputClasses)
                ->toArray(),
        ];
    }
}
