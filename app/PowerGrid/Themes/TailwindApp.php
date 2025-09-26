<?php

namespace App\PowerGrid\Themes;

use PowerComponents\LivewirePowerGrid\Themes\Tailwind as BaseTailwind;

class TailwindApp extends BaseTailwind
{
    public function table(): array
    {
        $theme = parent::table();

        // Remove negative horizontal margins and let the page/card provide padding
        $theme['layout']['base'] = 'p-1 align-middle inline-block min-w-full w-full';
        $theme['layout']['container'] = 'overflow-x-auto';

        // Keep borders, but avoid dark defaults conflicting with site
        $theme['layout']['div'] = 'rounded-t-lg relative border-x border-t border-gray-200 bg-white';

        // Softer header/body tones aligned with site palette
        $theme['header']['thead'] = 'shadow-sm rounded-t-lg bg-gray-50';
        $theme['header']['th'] = 'font-semibold px-6 py-3 text-left text-xs text-gray-600 tracking-wider whitespace-nowrap';
        $theme['searchBox']['input'] = 'flex items-center ring-1 ring-gray-300 focus:ring-2 focus:ring-blue-500 bg-white text-gray-700 pl-8 pr-3 py-2 placeholder:text-gray-400 w-full md:w-72';
        $theme['searchBox']['iconSearch'] = 'text-gray-400 mr-2 w-5 h-5';
        $theme['searchBox']['iconClose'] = 'text-gray-400';

        $theme['body']['tbody'] = 'text-gray-900';
        $theme['body']['tr'] = 'border-b border-gray-100 hover:bg-gray-50';
        $theme['body']['td'] = 'px-6 py-3 whitespace-nowrap';

        $theme['footer']['footer'] = 'border-x border-b rounded-b-lg border-gray-200 bg-white';
        $theme['footer']['footer_with_pagination'] = 'md:flex md:flex-row w-full items-center py-3 bg-white overflow-y-auto pl-4 pr-4 relative';

        return $theme;
    }
}


