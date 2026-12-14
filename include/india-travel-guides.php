<?php

return [
    'india-esim-guide' => [
        'slug' => 'india-esim-guide',
        'topic' => 'trip-planning',
        'title' => 'India eSIM Guide for Travellers | Garh Jaisal Haveli',
        'description' => 'Compare travel eSIM, roaming and local SIM options for India. Check compatibility, calls and coverage before travelling from Delhi to Jaisalmer.',
        'h1' => 'India eSIM guide for travellers',
        'eyebrow' => 'India travel planning',
        'quick_answer' => 'A travel eSIM can be convenient if your phone is unlocked and supported. Check whether it includes calls or SMS, when the plan starts, and whether it covers your route.',
        'lede' => 'Mobile data can help you find your driver and download directions when you land. Choose a plan that fits the services you actually need from the airport to Rajasthan.',
        'hero_image' => 'img/4.webp',
        'hero_alt' => 'Rooftop seating overlooking Jaisalmer’s sandstone city',
        'hero_caption' => 'Save your arrival instructions before travelling from the airport to Jaisalmer Fort.',
        'date_published' => '2026-12-11',
        'date_modified' => '2026-12-11',
        'date_display' => '11 December 2026',
        'toc' => [
            ['id' => 'compare-plans', 'label' => 'Compare your options'],
            ['id' => 'prepare-your-phone', 'label' => 'Set up before you fly'],
            ['id' => 'reach-the-haveli', 'label' => 'Keep arrival details offline'],
        ],
        'sections' => [
            [
                'id' => 'compare-plans',
                'heading' => 'Travel eSIM, roaming or a local SIM?',
                'blocks' => [
                    ['type' => 'table', 'headers' => ['Option', 'What to check'], 'rows' => [
                        ['Travel eSIM', 'Device compatibility, India coverage, activation date and whether the plan includes a phone number or SMS.'],
                        ['Home carrier roaming', 'Day charges, data allowance and whether your home line can still receive calls or verification messages.'],
                        ['Local SIM', 'Provider availability, identity requirements, activation process and support for your exact device.'],
                    ]],
                    ['type' => 'paragraph', 'text' => 'With a data-only plan you can use messaging apps over data. A normal phone call or SMS can require a separate supported line. Ask your provider what the plan includes before you rely on it for verification codes.'],
                ],
            ],
            [
                'id' => 'prepare-your-phone',
                'heading' => 'What to check before buying an eSIM',
                'items' => [
                    'Check your exact phone model, where it was sold and any carrier lock. Follow the manufacturer’s steps for your device.',
                    'Read when the validity period starts. Some plans start on installation and others on connection to a supported network.',
                    'Save the activation instructions and provider contact details while you have Wi-Fi. Follow the provider’s guidance before changing roaming settings.',
                ],
            ],
            [
                'id' => 'reach-the-haveli',
                'heading' => 'From arrivals to Garh Jaisal Haveli',
                'paragraphs' => [
                    'Save your driver’s meeting point and the hotel number offline. For a car trip, use [Private Transfers](car-rental.php#car-travel-quote) and give your airport, terminal or station, date and luggage count.',
                    'Cars stop at Fort Parking. Save the [walking directions to Garh Jaisal Haveli](direction.php) as well as the hotel pin. Download maps before heading out to quieter desert areas.',
                ],
            ],
        ],
        'sources' => [
            ['label' => 'Apple Support — using an eSIM while travelling', 'url' => 'https://support.apple.com/en-in/118227', 'note' => 'iPhone compatibility, unlocking and travel plan options.'],
            ['label' => 'Google Pixel Help — SIM and eSIM setup', 'url' => 'https://support.google.com/pixelphone/answer/7086887', 'note' => 'Pixel model and carrier compatibility guidance.'],
        ],
        'related' => [
            ['label' => 'Arrival', 'title' => 'How to reach Jaisalmer', 'text' => 'Compare air, rail and road, then plan the final walk.', 'href' => 'how-to-reach-jaisalmer.php'],
            ['label' => 'Itinerary', 'title' => 'Golden Triangle and Jaisalmer', 'text' => 'Plan a route from Delhi to the Thar.', 'href' => 'golden-triangle-jaisalmer-guide.php'],
        ],
        'cta_title' => 'Arrange your Rajasthan pickup',
        'cta_text' => 'Share your arrival point, onward destination and group size for a private transfer quote.',
        'cta_primary_label' => 'Explore private transfers',
        'cta_primary_href' => 'car-rental.php',
        'cta_secondary_label' => 'Ask the hotel',
        'cta_secondary_href' => 'contact.php?topic=arrival',
    ],
    'golden-triangle-jaisalmer-guide' => [
        'slug' => 'golden-triangle-jaisalmer-guide',
        'topic' => 'trip-planning',
        'title' => 'Golden Triangle to Jaisalmer | Rajasthan Itinerary',
        'description' => 'Plan Delhi, Agra and Jaipur, then extend your Golden Triangle trip through Jodhpur to Jaisalmer Fort. Compare routes, overnight stops and private cars.',
        'h1' => 'From the Golden Triangle to Jaisalmer',
        'eyebrow' => 'Delhi, Agra, Jaipur and western Rajasthan',
        'quick_answer' => 'The Golden Triangle links Delhi, Agra and Jaipur. To continue west, give Jodhpur its own stop and allow a separate drive day to reach Jaisalmer.',
        'lede' => 'The three-city circuit works on its own. Add western Rajasthan when you have enough time for the longer road legs and a stay inside Jaisalmer Fort.',
        'hero_image' => 'img/v2/rooftop-dusk.jpg',
        'hero_alt' => 'Sandstone rooftops of Jaisalmer Fort at dusk',
        'hero_caption' => 'A stay inside Jaisalmer Fort is an optional western extension of the classic Golden Triangle.',
        'date_published' => '2026-12-11',
        'date_modified' => '2026-12-11',
        'date_display' => '11 December 2026',
        'toc' => [
            ['id' => 'golden-triangle', 'label' => 'A Golden Triangle outline'],
            ['id' => 'continue-west', 'label' => 'Continue west to Jaisalmer'],
            ['id' => 'choose-your-stay', 'label' => 'Choose a Fort and desert stay'],
        ],
        'sections' => [
            [
                'id' => 'golden-triangle',
                'heading' => 'Delhi, Agra and Jaipur in six days',
                'blocks' => [
                    ['type' => 'table', 'headers' => ['Suggested time', 'Plan'], 'rows' => [
                        ['Days 1–2 · Delhi', 'Leave your arrival day flexible. On the next day, choose Old Delhi or a Mughal monument and build nearby sights around it.'],
                        ['Day 3 · Agra', 'Travel from Delhi and make time for Agra Fort. Check current visiting hours and ticket arrangements for the Taj Mahal before choosing your visit.'],
                        ['Days 4–5 · Jaipur', 'Continue to Jaipur. Give Amber Fort and the old city separate blocks of time. Add a Fatehpur Sikri stop only if the route and schedule allow.'],
                        ['Day 6 · Onward travel', 'Return towards Delhi Airport or start the Rajasthan extension. Add a margin before any flight.'],
                    ]],
                ],
            ],
            [
                'id' => 'continue-west',
                'heading' => 'Can you add Jaisalmer to the Golden Triangle?',
                'paragraphs' => [
                    'Yes. Instead of returning straight to Delhi, travel from Jaipur to Jodhpur and spend time in the old city before continuing to Jaisalmer. Treat each leg as a separate travel day. Check your exact pickup and drop-off points against the [transfer planner](car-rental.php#transfer-routes).',
                    'For a longer trip, compare Jaipur, Jodhpur, Udaipur and Jaisalmer in our [Rajasthan travel guide](rajasthan-travel-guide.php). Choose the final city around your onward connections. You can ask Garh Jaisal Haveli about a Delhi Airport pickup, a private car with or without accommodation, and an airport return.',
                ],
            ],
            [
                'id' => 'choose-your-stay',
                'heading' => 'A Fort stay and a desert outing',
                'paragraphs' => [
                    'At Garh Jaisal Haveli, use the Fort as your base for walking and rooftop dining. Choose a same-evening safari if you prefer to sleep at the haveli, or compare a Swiss tent with sleeping under the stars.',
                    'Browse [Fort and desert packages](pack.php#stay-safari-packages) by number of nights. Tell us which cities you want, where your trip ends and whether you want a car or a car with hotels.',
                ],
            ],
        ],
        'sources' => [
            ['label' => 'Incredible India — Golden Triangle', 'url' => 'https://www.prod.incredibleindia.gov.in/content/incredible-india-v2/en/itineraries/pan-india/traversing-the-golden-triangle.html', 'note' => 'Official introduction to the Delhi, Agra and Jaipur circuit.'],
            ['label' => 'Rajasthan Tourism — suggested itineraries', 'url' => 'https://www.tourism.rajasthan.gov.in/suggested-itineraries.html', 'note' => 'Suggested city pairings and road itinerary ideas.'],
        ],
        'related' => [
            ['label' => 'Rajasthan', 'title' => 'Private Rajasthan journeys', 'text' => 'Compare other routes and ask about hotels with a car.', 'href' => 'rajasthan-tours.php'],
            ['label' => 'Arrival', 'title' => 'India eSIM guide', 'text' => 'Save your pickup and directions before you fly.', 'href' => 'india-esim-guide.php'],
        ],
        'cta_title' => 'Plan a Golden Triangle and Jaisalmer trip',
        'cta_text' => 'Share your arrival and departure points and the cities you want to see for a private itinerary quote.',
        'cta_primary_label' => 'Request a Rajasthan itinerary',
        'cta_primary_href' => 'custom-itinerary.php?mode=rajasthan',
        'cta_secondary_label' => 'Ask the hotel',
        'cta_secondary_href' => 'contact.php?topic=visit-planning',
    ],
];
