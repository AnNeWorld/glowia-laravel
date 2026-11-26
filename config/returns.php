<?php

return [
    // Delivery ke kitne din tak return allowed (jewellery ke liye 7 din standard)
    'window_days' => 7,

    'reasons' => [
        'damaged'          => 'Product damaged / broken',
        'wrong_item'       => 'Wrong item received',
        'not_as_described' => 'Not as described / looks different',
        'quality'          => 'Quality issue (tarnish, stone missing, polish)',
        'missing'          => 'Item or parts missing',
        'size'             => 'Size / fit issue',
        'changed_mind'     => 'Changed my mind',
    ],

    // In reasons mein photo mandatory (Flipkart bhi damaged/wrong item pe photo mangta hai)
    'photo_required' => ['damaged', 'wrong_item', 'not_as_described', 'quality', 'missing'],

    'max_photos' => 5,
];