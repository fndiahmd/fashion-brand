<?php
// FILE: database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin NOIRVÉ',
            'email'    => 'admin@noirve.com',
            'role'     => 'admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Regular user
        User::create([
            'name'     => 'Amelia Wijaya',
            'email'    => 'user@noirve.com',
            'role'     => 'user',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Categories
        $categories = ['Outerwear', 'Tops', 'Bottoms', 'Dresses', 'Accessories'];
        $cats = [];
        foreach ($categories as $cat) {
            $cats[$cat] = Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }

        // Products - 10 fashion items
        $products = [
            [
                'category' => 'Outerwear',
                'name'     => 'Oversized Wool Coat',
                'desc'     => 'A refined take on the classic oversized silhouette. Crafted from premium Italian wool with a clean, minimalist cut. Features side pockets and a single-button closure. Dry clean only. Material: 80% Wool, 20% Cashmere.',
                'price'    => 2890000,
                'orig'     => null,
                'stock'    => 25,
                'featured' => true,
            ],
            [
                'category' => 'Outerwear',
                'name'     => 'Structured Blazer',
                'desc'     => 'Tailored in a timeless silhouette with clean lapels and a single-button closure. Perfect for layering over any look. Material: 70% Polyester, 30% Viscose.',
                'price'    => 1650000,
                'orig'     => 2100000,
                'stock'    => 30,
                'featured' => true,
            ],
            [
                'category' => 'Tops',
                'name'     => 'Silk Drape Blouse',
                'desc'     => 'An effortlessly fluid blouse with a waterfall drape. The lightweight silk fabric moves beautifully, making it perfect for both day and evening. Material: 100% Silk.',
                'price'    => 1290000,
                'orig'     => 1650000,
                'stock'    => 40,
                'featured' => true,
            ],
            [
                'category' => 'Tops',
                'name'     => 'Ribbed Cashmere Sweater',
                'desc'     => 'Luxuriously soft ribbed sweater in a relaxed fit. The cashmere blend provides warmth without bulk. Available in classic neutral tones. Material: 60% Cashmere, 40% Merino Wool.',
                'price'    => 1890000,
                'orig'     => null,
                'stock'    => 20,
                'featured' => false,
            ],
            [
                'category' => 'Tops',
                'name'     => 'Linen Boxy Shirt',
                'desc'     => 'A boxy, relaxed-fit shirt in premium washed linen. The slightly oversized cut creates an effortlessly cool, editorial look. Material: 100% Linen.',
                'price'    => 890000,
                'orig'     => null,
                'stock'    => 50,
                'featured' => false,
            ],
            [
                'category' => 'Bottoms',
                'name'     => 'Wide-Leg Trousers',
                'desc'     => 'Flowing wide-leg trousers with a high waist and pleat detail at the front. Cut from a fluid fabric that drapes beautifully as you move. Material: 70% Viscose, 30% Polyester.',
                'price'    => 980000,
                'orig'     => null,
                'stock'    => 35,
                'featured' => true,
            ],
            [
                'category' => 'Bottoms',
                'name'     => 'Tailored Cigarette Pants',
                'desc'     => 'Slim, straight-cut cigarette pants with a high rise and pressed crease. A wardrobe essential that works from desk to dinner. Material: 65% Polyester, 35% Viscose.',
                'price'    => 1150000,
                'orig'     => 1450000,
                'stock'    => 28,
                'featured' => false,
            ],
            [
                'category' => 'Dresses',
                'name'     => 'Asymmetric Midi Dress',
                'desc'     => 'An architectural asymmetric hemline gives this midi dress a sculptural, editorial quality. The draped neckline adds a touch of softness. Material: 95% Polyester, 5% Elastane.',
                'price'    => 1750000,
                'orig'     => null,
                'stock'    => 15,
                'featured' => true,
            ],
            [
                'category' => 'Dresses',
                'name'     => 'Slip Satin Dress',
                'desc'     => 'A minimalist slip dress in liquid satin. The bias-cut construction hugs the body and catches the light beautifully. Style alone or layered under a blazer. Material: 100% Polyester Satin.',
                'price'    => 1390000,
                'orig'     => 1750000,
                'stock'    => 22,
                'featured' => false,
            ],
            [
                'category' => 'Accessories',
                'name'     => 'Leather Structured Tote',
                'desc'     => 'A sophisticated structured tote in smooth, full-grain leather. Spacious interior with interior zip pocket. Magnetic snap closure. Hand or shoulder carry. Material: 100% Full-Grain Leather.',
                'price'    => 3250000,
                'orig'     => null,
                'stock'    => 12,
                'featured' => true,
            ],
        ];

        foreach ($products as $p) {
            Product::create([
                'category_id'    => $cats[$p['category']]->id,
                'name'           => $p['name'],
                'slug'           => Str::slug($p['name']),
                'description'    => $p['desc'],
                'price'          => $p['price'],
                'original_price' => $p['orig'],
                'stock'          => $p['stock'],
                'image'          => null,
                'is_featured'    => $p['featured'],
                'is_active'      => true,
            ]);
        }
    }
}