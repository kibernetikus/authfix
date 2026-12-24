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
        'boolean' => 'Invalid switch value.',
    ],

    'settings' => [
        'title' => 'Authentication settings',
        'password_section' => 'Password policy',
        'min_length' => 'Minimum password length',
        'min_length_hint' => 'From :min to :max characters. Applies to registration, password change in the profile, password reset and user creation/editing in the admin panel. The error message for a short password is updated automatically; existing passwords are not changed.',
        'features_section' => 'Additional features',
        'dashed_uuid' => 'Dashed offline UUIDs',
        'dashed_uuid_hint' => 'Applies to Minecraft offline mode (mc-offline). When disabled, the standard Azuriom UUID format without dashes is used.',
        'dashed_uuid_warning' => 'Enabling this option converts existing 32-character UUIDs to the dashed format. Disabling it does not convert UUIDs back to the previous format.',
        'case_insensitive_usernames' => 'Case-insensitive username collision prevention',
        'case_insensitive_usernames_hint' => 'Usernames are checked for availability case-insensitively on registration, username change in the profile and user creation/editing in the admin panel.',
    ],
];
