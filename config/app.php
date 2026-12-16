<?php
declare(strict_types=1);

return [
    'name' => 'ExamiGuard',
    'mode' => 'demo',
    'roles' => [
        'student' => [
            'label' => 'Student',
            'dashboard' => 'student-dashboard',
        ],
        'professor' => [
            'label' => 'Professor',
            'dashboard' => 'professor-dashboard',
        ],
        'admin' => [
            'label' => 'Administrator',
            'dashboard' => 'admin-dashboard',
        ],
    ],
];
