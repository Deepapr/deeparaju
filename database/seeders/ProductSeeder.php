<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Bluetooth Headphones',
                'description' => 'Premium quality wireless headphones with noise cancellation, 30-hour battery life, and superior sound quality. Perfect for music lovers and professionals.',
                'price' => 79.99,
                'stock' => 45,
                'category' => 'Electronics',
                'image' => '/images/products/headphones.svg',
            ],
            [
                'name' => 'USB-C Fast Charging Cable',
                'description' => 'Durable USB-C charging cable with fast charging support. Compatible with all USB-C devices. Length: 6ft.',
                'price' => 12.99,
                'stock' => 120,
                'category' => 'Electronics',
                'image' => '/images/products/charging-cable.svg',
            ],
            [
                'name' => '4K USB Webcam',
                'description' => 'Professional 4K USB webcam with built-in microphone. Perfect for streaming, video calls, and content creation.',
                'price' => 89.99,
                'stock' => 32,
                'category' => 'Electronics',
                'image' => '/images/products/webcam.svg',
            ],
            [
                'name' => 'Mechanical Gaming Keyboard',
                'description' => 'RGB backlit mechanical gaming keyboard with customizable switches and programmable keys. Wired connection.',
                'price' => 129.99,
                'stock' => 28,
                'category' => 'Electronics',
                'image' => '/images/products/keyboard.svg',
            ],
            [
                'name' => 'Ergonomic Mouse Pad',
                'description' => 'Large non-slip mouse pad with wrist rest support. Ideal for gaming and long work sessions.',
                'price' => 24.99,
                'stock' => 85,
                'category' => 'Electronics',
                'image' => '/images/products/mousepad.svg',
            ],
            [
                'name' => 'Portable SSD 1TB',
                'description' => 'Fast portable SSD with 1TB storage capacity. USB 3.1 connection for rapid file transfers. Perfect for backing up data.',
                'price' => 99.99,
                'stock' => 38,
                'category' => 'Electronics',
                'image' => '/images/products/ssd.svg',
            ],
            [
                'name' => 'Premium Cotton T-Shirt',
                'description' => 'High-quality 100% cotton t-shirt. Comfortable, breathable, and perfect for everyday wear. Available in multiple colors.',
                'price' => 19.99,
                'stock' => 150,
                'category' => 'Clothing',
                'image' => '/images/products/tshirt.svg',
            ],
            [
                'name' => 'Denim Jeans',
                'description' => 'Classic blue denim jeans with a comfortable fit. Durable and versatile for casual and semi-casual occasions.',
                'price' => 59.99,
                'stock' => 75,
                'category' => 'Clothing',
                'image' => '/images/products/jeans.svg',
            ],
            [
                'name' => 'Sports Running Shoes',
                'description' => 'Lightweight running shoes with cushioned insoles and breathable mesh upper. Suitable for all types of workouts.',
                'price' => 89.99,
                'stock' => 42,
                'category' => 'Footwear',
                'image' => '/images/products/shoes.svg',
            ],
            [
                'name' => 'Stainless Steel Water Bottle',
                'description' => 'Eco-friendly stainless steel water bottle. Keeps beverages hot for 12 hours or cold for 24 hours. 32oz capacity.',
                'price' => 29.99,
                'stock' => 95,
                'category' => 'Home & Kitchen',
                'image' => '/images/products/water-bottle.svg',
            ],
            [
                'name' => 'Non-Stick Frying Pan Set',
                'description' => 'Set of 2 non-stick frying pans in different sizes. Compatible with all cooktops. Easy to clean and maintain.',
                'price' => 39.99,
                'stock' => 55,
                'category' => 'Home & Kitchen',
                'image' => '/images/products/frying-pan.svg',
            ],
            [
                'name' => 'LED Desk Lamp',
                'description' => 'Adjustable LED desk lamp with three brightness levels. Touch control and flexible neck design.',
                'price' => 34.99,
                'stock' => 68,
                'category' => 'Home & Kitchen',
                'image' => '/images/products/desk-lamp.svg',
            ],
            [
                'name' => 'Yoga Mat Premium',
                'description' => 'Non-slip yoga mat with extra cushioning. Eco-friendly TPE material. Includes carrying strap for easy transport.',
                'price' => 44.99,
                'stock' => 40,
                'category' => 'Sports & Outdoors',
                'image' => '/images/products/yoga-mat.svg',
            ],
            [
                'name' => 'Dumbbells Set 20lbs',
                'description' => 'Pair of adjustable dumbbells with a total weight of 20lbs. Rubber-coated for durability and grip.',
                'price' => 54.99,
                'stock' => 35,
                'category' => 'Sports & Outdoors',
                'image' => '/images/products/dumbbells.svg',
            ],
            [
                'name' => 'Camping Tent 4-Person',
                'description' => 'Spacious 4-person camping tent with waterproof fabric. Easy setup and includes ventilation windows.',
                'price' => 119.99,
                'stock' => 22,
                'category' => 'Sports & Outdoors',
                'image' => '/images/products/camping-tent.svg',
            ],
            [
                'name' => 'Smart Watch Fitness Tracker',
                'description' => 'Advanced fitness tracker with heart rate monitor, step counter, and sleep tracking. Water-resistant design.',
                'price' => 149.99,
                'stock' => 50,
                'category' => 'Electronics',
                'image' => '/images/products/smartwatch.svg',
            ],
            [
                'name' => 'Portable Phone Charger 20000mAh',
                'description' => 'High-capacity power bank with dual USB ports. Can charge two devices simultaneously. Fast charging support.',
                'price' => 44.99,
                'stock' => 110,
                'category' => 'Electronics',
                'image' => '/images/products/power-bank.svg',
            ],
            [
                'name' => 'Professional Camera Tripod',
                'description' => 'Adjustable camera tripod with ball head mount. Suitable for photography, videography, and streaming.',
                'price' => 59.99,
                'stock' => 33,
                'category' => 'Electronics',
                'image' => '/images/products/tripod.svg',
            ],
            [
                'name' => 'Winter Beanie Hat',
                'description' => 'Warm and cozy beanie hat made from premium acrylic. Perfect for cold weather. Available in various colors.',
                'price' => 14.99,
                'stock' => 200,
                'category' => 'Clothing',
                'image' => '/images/products/beanie.svg',
            ],
            [
                'name' => 'Leather Wallet',
                'description' => 'Genuine leather wallet with RFID blocking technology. Multiple card slots and coin compartment.',
                'price' => 49.99,
                'stock' => 65,
                'category' => 'Accessories',
                'image' => '/images/products/wallet.svg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
