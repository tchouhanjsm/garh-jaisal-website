<?php

return [
    'stops' => [
        'gadisar-lake' => [
            'name' => 'Gadisar Lake',
            'description' => 'Once a water source for the city, Gadisar is ringed by sandstone shrines and pavilions. Walk the shore for views across the water.',
            'image' => 'img/rickshaw/gadisar-lake.webp',
            'alt' => 'Sandstone pavilions at Gadisar Lake in Jaisalmer',
        ],
        'vyas-chhatri' => [
            'name' => 'Vyas Chhatri',
            'description' => 'This collection of sandstone cenotaphs sits on a rise above the city. Look for open-sided domes and carved columns.',
            'image' => 'img/rickshaw/vyas-chhatri.webp',
            'alt' => 'Sandstone cenotaphs at Vyas Chhatri in Jaisalmer',
            'credit' => ['Ankitponkia', 'https://commons.wikimedia.org/wiki/File:Vyas_Chhatri,_Jaisalmer,_Rajasthan_083525.jpg'],
        ],
        'patwon-ki-haveli' => [
            'name' => 'Patwon Ki Haveli',
            'description' => 'Five merchant mansions stand side by side in the old city. Look up from the lane to see the carved balconies and stone screens.',
            'image' => 'img/rickshaw/patwon-ki-haveli.webp',
            'alt' => 'Carved balconies on the sandstone façade of Patwon Ki Haveli',
            'credit' => ['Meghashah21', 'https://commons.wikimedia.org/wiki/File:Patwa_Haveli,_Jaisalmer_-_front_facade.jpg'],
        ],
        'bada-bagh' => [
            'name' => 'Bada Bagh',
            'description' => 'A hillside outside Jaisalmer holds the royal cenotaphs of its former rulers. Follow the paths among the domed memorials and look out across the desert.',
            'image' => 'img/rickshaw/bada-bagh.webp',
            'alt' => 'Domed royal cenotaphs on the hillside at Bada Bagh',
        ],
        'fort-gate' => [
            'name' => 'Jaisalmer Fort Gate',
            'description' => 'Stop at the entrance to the Golden Fort and look up at the sandstone ramparts. The lanes outside the gate connect the Fort to the old city.',
            'image' => 'img/rickshaw/jaisalmer-fort.webp',
            'alt' => 'Jaisalmer Fort’s sandstone ramparts above the old city',
        ],
    ],
    'routes' => [
        'city-highlights' => [
            'name' => 'Lake, Cenotaphs & Haveli',
            'timing' => 'Up to 3 hours',
            'fare' => 750,
            'stops' => ['gadisar-lake', 'vyas-chhatri', 'patwon-ki-haveli'],
        ],
        'royal-cenotaphs' => [
            'name' => 'Bada Bagh Royal Cenotaphs',
            'timing' => 'Up to 2 hours',
            'fare' => 650,
            'stops' => ['bada-bagh'],
            'note' => 'About a 20-minute drive from Jaisalmer.',
        ],
        'golden-city-sunset' => [
            'name' => 'Golden City at Sunset',
            'timing' => 'After lunch to just after sunset',
            'fare' => 1050,
            'stops' => ['patwon-ki-haveli', 'fort-gate', 'gadisar-lake'],
            'note' => 'Finish at your restaurant or another drop-off point of your choice within Jaisalmer.',
        ],
    ],
];
