<?php
return [
    'heritage_room' => [
        'bed' => 'King-size bed',
        'max_guests' => 2,
        'refund_notice_days' => 30,
        'assignment_note' => 'We assign a room within the Heritage Room category. You can request a preferred room, subject to availability.',
        'rate_periods' => [
            [
                'label' => 'Regular season',
                'dates' => '1 October 2026 – 31 March 2027',
                'with_breakfast' => 5500,
                'room_only' => 4700,
            ],
            [
                'label' => 'New Year',
                'dates' => '21 December 2026 – 4 January 2027',
                'with_breakfast' => 6500,
                'room_only' => 5700,
            ],
        ],
        'extra_bed_rates' => ['with_breakfast' => 1800, 'room_only' => 1500],
    ],
    'stay_hours' => [
        'check_in' => '1:00 pm',
        'check_out' => '11:00 am',
    ],
    'kitchen' => [
        'opens' => '07:30',
        'closes' => '22:30',
        'last_order' => '22:00',
        'dinner_requests_from' => '17:00',
    ],
    'desert_departures' => '2:30 PM in summer and 1:30 PM in winter',
];
