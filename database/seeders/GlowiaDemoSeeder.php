<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class GlowiaDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Copy existing public/images samples into storage/app/public/products and public/uploads/slider
        $storageProductsDir = storage_path('app/public/products');
        $sliderDir = public_path('uploads/slider');
        File::ensureDirectoryExists($storageProductsDir);
        File::ensureDirectoryExists($sliderDir);

        $productSamples = [
            'e1.jpg', 'e2.jpg', 'e3.jpg', 'e4.jpg',
            'n1.jpg', 'n2.jpg', 'n3.jpg', 'n4.jpg',
            'r1.jpg', 'r2.jpg', 'r3.jpg', 'r4.jpg',
            'er1.jpg', 'er2.jpg', 'a.jpg', 'b.jpg',
        ];
        foreach ($productSamples as $file) {
            $src = public_path('images/' . $file);
            $dst = $storageProductsDir . DIRECTORY_SEPARATOR . $file;
            if (File::exists($src) && !File::exists($dst)) {
                File::copy($src, $dst);
            }
        }

        foreach (['a.jpg', 'b.jpg', 'c.jpg'] as $slideImg) {
            $src = public_path('images/' . $slideImg);
            $dst = $sliderDir . DIRECTORY_SEPARATOR . $slideImg;
            if (File::exists($src) && !File::exists($dst)) {
                File::copy($src, $dst);
            }
        }

        User::firstOrCreate(
            ['email' => 'admin@glowiajewels.com'],
            ['name' => 'Glowia Admin', 'password' => Hash::make('password')]
        );

        Setting::firstOrCreate(
            ['email' => 'glowiajewels@gmail.com'],
            [
                'shop_name' => 'Glowia Jewels',
                'contact_number' => '+91 98765 43210',
                'location' => 'Jaipur, India',
                'address' => 'Johari Bazaar, Jaipur, Rajasthan',
            ]
        );

        if (Slider::count() === 0) {
            Slider::create([
                'title' => 'Timeless Gold & Diamond Jewellery',
                'description' => 'Handcrafted luxury for every occasion',
                'image' => 'a.jpg',
                'type' => 'image',
                'status' => 1,
            ]);
            Slider::create([
                'title' => 'Bridal & Festive Collection',
                'description' => 'Celebrate every moment with Glowia Jewels',
                'image' => 'b.jpg',
                'type' => 'image',
                'status' => 1,
            ]);
        }

        if (Category::count() === 0) {
            $categories = [
                ['name' => 'Earrings', 'slug' => 'earrings', 'image' => 'images/e1.jpg', 'description' => 'Elegant gold and diamond earrings', 'status' => 1],
                ['name' => 'Necklaces', 'slug' => 'necklaces', 'image' => 'images/n1.jpg', 'description' => 'Statement and daily wear necklaces', 'status' => 1],
                ['name' => 'Rings', 'slug' => 'rings', 'image' => 'images/r1.jpg', 'description' => 'Solitaire, couple, and festive rings', 'status' => 1],
                ['name' => 'Bridal Sets', 'slug' => 'bridal-sets', 'image' => 'images/g2.jpg', 'description' => 'Handcrafted bridal jewellery', 'status' => 1],
            ];
            foreach ($categories as $cat) {
                Category::create($cat);
            }
        }

        $earringsId = Category::where('slug', 'earrings')->value('id') ?? 1;
        $necklacesId = Category::where('slug', 'necklaces')->value('id') ?? 2;
        $ringsId = Category::where('slug', 'rings')->value('id') ?? 3;
        $bridalId = Category::where('slug', 'bridal-sets')->value('id') ?? 4;

        if (Product::count() === 0) {
            $products = [
                [
                    'category_id' => $earringsId,
                    'name' => 'Royal Kundan Drop Earrings',
                    'slug' => 'royal-kundan-drop-earrings',
                    'sku' => 'GJ-ER-001',
                    'brand' => 'Glowia Signature',
                    'short_description' => '22K gold-plated kundan drop earrings with pearl finish.',
                    'description' => 'Handcrafted kundan drop earrings designed for weddings and festive occasions.',
                    'images' => ['products/e1.jpg', 'products/e2.jpg'],
                    'selling_price' => 12500,
                    'discount_price' => 9999,
                    'stock_qty' => 15,
                    'purity' => '22K',
                    'product_type' => 'women',
                    'is_featured' => true,
                    'is_trending' => true,
                    'status' => true,
                ],
                [
                    'category_id' => $necklacesId,
                    'name' => 'Aurelia Solitaire Pendant Necklace',
                    'slug' => 'aurelia-solitaire-pendant-necklace',
                    'sku' => 'GJ-NK-002',
                    'brand' => 'Glowia Fine',
                    'short_description' => 'Minimalist 18K rose gold pendant necklace.',
                    'description' => 'Crafted for everyday elegance with certified solitaire sparkle.',
                    'images' => ['products/n1.jpg', 'products/n2.jpg'],
                    'selling_price' => 24500,
                    'discount_price' => 21499,
                    'stock_qty' => 10,
                    'purity' => '18K',
                    'product_type' => 'women',
                    'is_featured' => true,
                    'is_trending' => true,
                    'status' => true,
                ],
                [
                    'category_id' => $ringsId,
                    'name' => 'Celeste Diamond Band Ring',
                    'slug' => 'celeste-diamond-band-ring',
                    'sku' => 'GJ-RG-003',
                    'brand' => 'Glowia Signature',
                    'short_description' => 'Classic 18K gold ring with pave diamond accents.',
                    'description' => 'Timeless diamond band suitable for engagements and anniversaries.',
                    'images' => ['products/r1.jpg', 'products/r2.jpg'],
                    'selling_price' => 18900,
                    'discount_price' => 15999,
                    'stock_qty' => 12,
                    'purity' => '18K',
                    'product_type' => 'women',
                    'is_featured' => true,
                    'is_trending' => false,
                    'status' => true,
                ],
                [
                    'category_id' => $ringsId,
                    'name' => 'Regal Heritage Signet Ring',
                    'slug' => 'regal-heritage-signet-ring',
                    'sku' => 'GJ-RG-004',
                    'brand' => 'Glowia Men',
                    'short_description' => 'Bold 22K gold men\'s statement ring.',
                    'description' => 'Precision-finished signet ring crafted for modern heritage style.',
                    'images' => ['products/r3.jpg', 'products/r4.jpg'],
                    'selling_price' => 22000,
                    'discount_price' => 19500,
                    'stock_qty' => 8,
                    'purity' => '22K',
                    'product_type' => 'men',
                    'is_featured' => true,
                    'is_trending' => true,
                    'status' => true,
                ],
                [
                    'category_id' => $earringsId,
                    'name' => 'Zoya Chandbali Studs',
                    'slug' => 'zoya-chandbali-studs',
                    'sku' => 'GJ-ER-005',
                    'brand' => 'Glowia Festive',
                    'short_description' => 'Lightweight festive chandbali earrings.',
                    'description' => 'Intricate filigree work paired with luminous pearls.',
                    'images' => ['products/e3.jpg', 'products/e4.jpg'],
                    'selling_price' => 8900,
                    'discount_price' => 7499,
                    'stock_qty' => 20,
                    'purity' => '22K',
                    'product_type' => 'women',
                    'is_featured' => false,
                    'is_trending' => true,
                    'status' => true,
                ],
                [
                    'category_id' => $necklacesId,
                    'name' => 'Maharani Bridal Choker Set',
                    'slug' => 'maharani-bridal-choker-set',
                    'sku' => 'GJ-NK-006',
                    'brand' => 'Glowia Bridal',
                    'short_description' => 'Grand bridal choker with matching jhumkas.',
                    'description' => 'Heirloom-grade bridal choker handcrafted by master karigars.',
                    'images' => ['products/n3.jpg', 'products/n4.jpg'],
                    'selling_price' => 45000,
                    'discount_price' => 38999,
                    'stock_qty' => 5,
                    'purity' => '22K',
                    'product_type' => 'women',
                    'is_featured' => true,
                    'is_trending' => true,
                    'status' => true,
                ],
                [
                    'category_id' => $bridalId,
                    'name' => 'Noor Bridal Elegance Set',
                    'slug' => 'noor-bridal-elegance-set',
                    'sku' => 'GJ-BR-007',
                    'brand' => 'Glowia Bridal',
                    'short_description' => 'Complete bridal necklace and earring ensemble.',
                    'description' => 'Designed to make your special day unforgettable.',
                    'images' => ['products/er1.jpg', 'products/er2.jpg'],
                    'selling_price' => 36000,
                    'discount_price' => 31500,
                    'stock_qty' => 6,
                    'purity' => '22K',
                    'product_type' => 'gift',
                    'is_featured' => true,
                    'is_trending' => false,
                    'status' => true,
                ],
                [
                    'category_id' => $earringsId,
                    'name' => 'Little Star Gold Studs',
                    'slug' => 'little-star-gold-studs',
                    'sku' => 'GJ-KD-008',
                    'brand' => 'Glowia Kids',
                    'short_description' => 'Skin-safe 18K gold studs for kids & gifting.',
                    'description' => 'Smooth-edged lightweight gold studs ideal for everyday wear.',
                    'images' => ['products/a.jpg', 'products/b.jpg'],
                    'selling_price' => 6500,
                    'discount_price' => 5499,
                    'stock_qty' => 18,
                    'purity' => '18K',
                    'product_type' => 'kids',
                    'is_featured' => false,
                    'is_trending' => false,
                    'status' => true,
                ],
            ];

            foreach ($products as $p) {
                Product::create($p);
            }
        }

        if (Collection::count() === 0) {
            Collection::create([
                'title' => 'Stera Signature',
                'description' => 'Modern everyday fine jewellery',
                'image' => 'images/n1.jpg',
                'icon' => 'bi bi-stars',
            ]);
            Collection::create([
                'title' => 'Bridal Heritage',
                'description' => 'Timeless bridal craft',
                'image' => 'images/g2.jpg',
                'icon' => 'bi bi-gem',
            ]);
        }
    }
}
