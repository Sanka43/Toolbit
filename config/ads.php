<?php

return [
    // Master switch. When false, no ad markup or scripts are rendered anywhere.
    'enabled' => (bool) env('ADS_ENABLED', false),

    // Allowed slots (docs/design/system.md §5). Set a slot to false to disable it.
    'slots' => [
        'home-banner' => true,
        'tool-below-results' => true,
        'tool-side' => true,
        'content-mid' => true,
        'blog' => true,
    ],
];
