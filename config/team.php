<?php

return [
    'fields' => [
        'image' => [
            'imageNote' => 'Image here <em><strong>must be</strong> 770px wide x 400px tall</em>',
            'width' => 770,
            'height' => 400,
        ]
    ],

    'details_template_id' => '__ID__',

    // the page the team details live under, used for the urls and the xml sitemap.
    // null when the site has no team detail pages. The installer sets it to 'team'
    'baseUrl' => null,

    'content' => true,

    'title2' => true,

    'intro' => true,

    'email' => true,

    'phone' => true,

    'mobile' => true,

    'fax' => true,
];
