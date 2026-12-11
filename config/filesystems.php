<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),
    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => env('MEDIA_STORAGE_PATH', storage_path('app/private')),
            'serve' => true,
            'throw' => true,
            'report' => true,
        ],
    ],
    'links' => [],
];
