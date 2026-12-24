<?php

return [
    'permission' => 'Manage authentication settings',

    'nav' => [
        'title' => 'Authentication',
        'settings' => 'Settings',
    ],

    'validation' => [
        'min_length_required' => 'Please specify the minimum password length.',
        'min_length_integer' => 'The minimum password length must be a whole number.',
        'min_length_min' => 'The minimum password length cannot be less than :min characters.',
        'min_length_max' => 'The minimum password length cannot be greater than :max characters.',
    ],

    'settings' => [
        'title' => 'Authentication settings',
        'password_section' => 'Password policy',
        'min_length' => 'Minimum password length',
        'min_length_hint' => 'From :min to :max characters. Applies to registration, password change in the profile, password reset and user creation/editing in the admin panel. The error message for a short password is updated automatically; existing passwords are not changed.',
        'info_section' => 'What else the plugin does',
        'info_uuid' => 'Offline player UUIDs (MinecraftOfflineGame) are returned with dashes for launcher compatibility; existing 32-character game_id values were converted by the migration.',
        'info_username' => 'Usernames are checked for availability case-insensitively on registration, username change in the profile and user creation/editing in the admin panel.',
    ],
];
