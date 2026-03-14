<?php
// Products data
$products = [
    [
        'id' => 1,
        'name' => 'Phonex Norker Solid',
        'price' => 50.05,
        'category' => 'headphones',
        'category_label' => 'Audio',
        'image' => '/images/minimalist_white_wireless_headphones.png',
        'description' => 'Premium wireless headphones with crystal clear sound quality.'
    ],
    [
        'id' => 2,
        'name' => 'Nodeuncod',
        'price' => 51.30,
        'category' => 'audio',
        'category_label' => 'Earbuds',
        'image' => '/images/minimalist_white_wireless_earbuds_case.png',
        'description' => 'Compact wireless earbuds with premium sound.'
    ],
    [
        'id' => 3,
        'name' => 'Adadio Conner',
        'price' => 55.00,
        'category' => 'smart-home',
        'category_label' => 'Smart Home',
        'image' => '/images/minimalist_white_smart_speaker.png',
        'description' => 'Smart speaker with voice assistant integration.'
    ],
    [
        'id' => 4,
        'name' => 'CCTV Meling',
        'price' => 40.05,
        'category' => 'cameras',
        'category_label' => 'Security',
        'image' => '/images/minimalist_white_smart_home_security_camera.png',
        'description' => 'HD security camera with night vision.'
    ],
    [
        'id' => 5,
        'name' => 'Sodea Poier 32',
        'price' => 8.50,
        'category' => 'audio',
        'category_label' => 'Audio',
        'image' => '/images/minimalist_white_smart_speaker.png',
        'description' => 'Portable speaker with deep bass.'
    ],
    [
        'id' => 6,
        'name' => 'Studio 9175',
        'price' => 56.10,
        'category' => 'accessories',
        'category_label' => 'Accessories',
        'image' => '/images/minimalist_white_wireless_earbuds_case.png',
        'description' => 'Professional audio accessories.'
    ],
    [
        'id' => 7,
        'name' => 'CCTV Meling Pro',
        'price' => 55.60,
        'category' => 'cameras',
        'category_label' => 'Security',
        'image' => '/images/minimalist_white_smart_home_security_camera.png',
        'description' => 'Advanced security camera with AI detection.'
    ],
    [
        'id' => 8,
        'name' => 'Sodea Poier 32 Plus',
        'price' => 8.50,
        'category' => 'audio',
        'category_label' => 'Audio',
        'image' => '/images/minimalist_white_smart_speaker.png',
        'description' => 'Enhanced portable speaker.'
    ],
    [
        'id' => 9,
        'name' => 'Sodea 9175',
        'price' => 56.10,
        'category' => 'accessories',
        'category_label' => 'Accessories',
        'image' => '/images/minimalist_white_wireless_earbuds_case.png',
        'description' => 'Premium accessories bundle.'
    ]
];

$recommendations = [
    [
        'id' => 10,
        'name' => 'TWS Bang',
        'price' => 30.10,
        'category_label' => 'Earbuds',
        'image' => '/images/minimalist_white_wireless_earbuds_case.png'
    ],
    [
        'id' => 11,
        'name' => 'Heclcooced Bepla',
        'price' => 9.03,
        'category_label' => 'Audio',
        'image' => '/images/minimalist_white_wireless_headphones.png'
    ],
    [
        'id' => 12,
        'name' => 'Adele Cheney',
        'price' => 58.00,
        'category_label' => 'Instruments',
        'image' => '/images/grand_piano_product_shot.png'
    ]
];

$categories = [
    ['slug' => 'all', 'name' => 'All Products'],
    ['slug' => 'headphones', 'name' => 'Headphones'],
    ['slug' => 'audio', 'name' => 'Audio'],
    ['slug' => 'cameras', 'name' => 'Cameras'],
    ['slug' => 'accessories', 'name' => 'Accessories'],
    ['slug' => 'smart-home', 'name' => 'Smart Home']
];

function getProductById($id) {
    global $products;
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}

function formatPrice($price) {
    return '$' . number_format($price, 2);
}
?>
