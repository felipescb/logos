<?php

return [

    // Use our app theme overrides
    'theme' => \App\PowerGrid\Themes\TailwindApp::class,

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
    'filter' => 'outside',

    // Persisting strategy
    'persist_driver' => 'cookies',

    // Export driver
    'exportable' => [
        'default' => 'openspout_v4',
        'openspout_v4' => [
            'xlsx' => \PowerComponents\LivewirePowerGrid\Components\Exports\OpenSpout\v4\ExportToXLS::class,
            'csv' => \PowerComponents\LivewirePowerGrid\Components\Exports\OpenSpout\v4\ExportToCsv::class,
        ],
    ],
];


