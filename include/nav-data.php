<?php
/**
 * Single source of truth for site navigation (header, mobile menu, footer).
 *
 * Rules (see docs/SITE-ARCHITECTURE.md):
 * - Only link to pages that exist and are live. Draft or hidden pages stay out.
 * - 'active' lists the $activePage values that highlight the item.
 */
return [
    'main' => [
        ['label' => 'Rooms', 'url' => 'room.php', 'active' => ['rooms']],
        ['label' => 'The Haveli', 'url' => 'about.php', 'active' => ['about', 'gallery']],
        ['label' => 'Dining', 'url' => 'restaurant.php', 'active' => ['dining']],
        [
            'label' => 'Experiences',
            'url' => 'pack.php',
            'active' => ['packages', 'transfers', 'blog'],
            'children' => [
                ['label' => 'Private transport', 'url' => 'car-rental.php'],
                ['label' => 'Journal', 'url' => 'blog.php'],
            ],
        ],
    ],
    'utilities' => [
        ['label' => 'Getting Here', 'url' => 'direction.php', 'active' => ['directions']],
        ['label' => 'Contact', 'url' => 'contact.php', 'active' => ['contact']],
    ],

    'footer' => [
        [
            'label' => 'Stay & dine',
            'children' => [
                ['label' => 'Heritage Rooms', 'url' => 'room.php'],
                ['label' => 'Book direct guide', 'url' => 'book-rooms-in-jaisalmer.php'],
                ['label' => 'Garh Jaisal’s Kitchen', 'url' => 'restaurant.php'],
            ],
        ],
        [
            'label' => 'Explore',
            'children' => [
                ['label' => 'Tours & experiences', 'url' => 'pack.php'],
                ['label' => 'Delhi Airport & Rajasthan transfers', 'url' => 'car-rental.php'],
                ['label' => 'Travel Journal', 'url' => 'blog.php'],
                ['label' => 'Photo gallery', 'url' => 'gallery.php'],
            ],
        ],
    ],
];
