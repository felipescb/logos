<?php

use App\PowerGrid\Themes\TailwindApp;
use PowerComponents\LivewirePowerGrid\Plugins\Export\OpenSpout\v5\ExportToCsv;
use PowerComponents\LivewirePowerGrid\Plugins\Export\OpenSpout\v5\ExportToXLS;

return [

    // Use our app theme overrides
    'theme' => TailwindApp::class,

    // Keep default TTL
    'cache_ttl' => null,

    // Plugins
    'plugins' => [
        'flatpickr' => [
            'locales' => [
                'pt_BR' => [
                    'locale' => 'pt',
                    'dateFormat' => 'd/m/Y H:i',
                    'enableTime' => true,
                    'time_24hr' => true,
                ],
            ],
        ],
        'select' => [
            'default' => 'tom',
            'tom' => [
                'plugins' => [
                    'clear_button' => [
                        'title' => 'Remove all selected options',
                    ],
                ],
            ],
            'slim' => [
                'settings' => [
                    'alwaysOpen' => false,
                ],
            ],
        ],
    ],

    // Display filters outside the table (collapsed by default, toggled by the filter button)
    'filter' => 'dropdown',

    // Persisting strategy
    'persist_driver' => 'cookies',

    // Export driver
    'exportable' => [
        'default' => 'openspout_v5',
        'openspout_v5' => [
            'xlsx' => ExportToXLS::class,
            'csv' => ExportToCsv::class,
        ],
    ],
];
