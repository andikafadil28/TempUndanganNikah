<?php

return [
    'default' => 'wedding-classic',
    'templates' => [
        'wedding-classic' => [
            'name' => 'Wedding Classic',
            'public_view' => 'templates.wedding-classic.public',
            'editor_view' => 'templates.wedding-classic.editor',
            'data_path' => 'templates/wedding-classic/invitation-data.json',
        ],
        'wedding-modern' => [
            'name' => 'Wedding Modern',
            'public_view' => 'templates.wedding-modern.public',
            'editor_view' => 'templates.wedding-modern.editor',
            'data_path' => 'templates/wedding-modern/invitation-data.json',
        ],
        'wedding-minimal' => [
            'name' => 'Wedding Minimal',
            'public_view' => 'templates.wedding-minimal.public',
            'editor_view' => 'templates.wedding-minimal.editor',
            'data_path' => 'templates/wedding-minimal/invitation-data.json',
        ],
    ],
];
