<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\Notification;
use App\Models\Promo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'UR-Plastic',
            'name' => 'Admin UR-Plastic',
            'email' => 'admin@urplastic.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081285298920',
        ]);

        // Sample Users
        $users = [];
        $userNames = [
            ['Budi', 'Santoso'], ['Siti', 'Nurhaliza'], ['Ahmad', 'Rizki'],
            ['Dewi', 'Kartika'], ['Andi', 'Pratama'], ['Rina', 'Wulandari'],
            ['Doni', 'Setiawan'], ['Maya', 'Sari'], ['Rudi', 'Hermawan'],
            ['Lisa', 'Permata'],
        ];
        foreach ($userNames as $i => $n) {
            $users[] = User::create([
                'first_name' => $n[0],
                'last_name' => $n[1],
                'name' => $n[0] . ' ' . $n[1],
                'email' => strtolower($n[0]) . '@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '08123456789' . $i,
                'province_city' => 'Tangerang, Banten',
            ]);
        }

        // Categories
        $categories = [
            ['name' => 'Pot Cream', 'slug' => 'pot-cream', 'icon' => 'fas fa-fill-drip'],
            ['name' => 'Pot Urine', 'slug' => 'pot-urine', 'icon' => 'fas fa-flask'],
            ['name' => 'Kemasan Kosmetik', 'slug' => 'kemasan-kosmetik', 'icon' => 'fas fa-box'],
            ['name' => 'Accesories Kemasan', 'slug' => 'accesories-kemasan', 'icon' => 'fas fa-tools'],
            ['name' => 'Sendok Obat', 'slug' => 'sendok-obat', 'icon' => 'fas fa-spoon'],
        ];
        foreach ($categories as $cat) {
            Category::create($cat + ['is_active' => true]);
        }

        // Products
        $products = [
            ['name' => 'Pot Cream 5gr / pot cream 5 gram', 'category_id' => 1, 'price' => 899, 'stock' => 500, 'weight_gram' => 10, 'min_order' => 10, 'sold_count' => 750, 'rating_avg' => 4.80, 'rating_count' => 25, 'is_featured' => true],
            ['name' => 'Pot Cream 10gr Premium', 'category_id' => 1, 'price' => 1200, 'stock' => 400, 'weight_gram' => 15, 'min_order' => 10, 'sold_count' => 520, 'rating_avg' => 4.50, 'rating_count' => 18, 'is_featured' => true],
            ['name' => 'Pot Cream 15gr Super', 'category_id' => 1, 'price' => 1500, 'stock' => 300, 'weight_gram' => 20, 'min_order' => 10, 'sold_count' => 380, 'rating_avg' => 4.70, 'rating_count' => 15],
            ['name' => 'Pot Cream 30gr Deluxe', 'category_id' => 1, 'price' => 2500, 'stock' => 250, 'weight_gram' => 35, 'min_order' => 5, 'sold_count' => 200, 'rating_avg' => 4.60, 'rating_count' => 12],
            ['name' => 'Pot Urine 60ml Steril', 'category_id' => 2, 'price' => 3500, 'stock' => 800, 'weight_gram' => 25, 'min_order' => 20, 'sold_count' => 1200, 'rating_avg' => 4.90, 'rating_count' => 30, 'is_featured' => true],
            ['name' => 'Pot Urine 100ml Premium', 'category_id' => 2, 'price' => 4500, 'stock' => 600, 'weight_gram' => 35, 'min_order' => 20, 'sold_count' => 890, 'rating_avg' => 4.85, 'rating_count' => 22],
            ['name' => 'Pot Urine 200ml Laboratorium', 'category_id' => 2, 'price' => 6500, 'stock' => 400, 'weight_gram' => 50, 'min_order' => 10, 'sold_count' => 450, 'rating_avg' => 4.70, 'rating_count' => 16],
            ['name' => 'Botol Toner 100ml', 'category_id' => 3, 'price' => 5200, 'stock' => 350, 'weight_gram' => 40, 'min_order' => 10, 'sold_count' => 320, 'rating_avg' => 4.40, 'rating_count' => 10, 'is_featured' => true],
            ['name' => 'Botol Serum 30ml Dropper', 'category_id' => 3, 'price' => 4800, 'stock' => 500, 'weight_gram' => 30, 'min_order' => 10, 'sold_count' => 670, 'rating_avg' => 4.65, 'rating_count' => 20],
            ['name' => 'Jar Kosmetik 50ml', 'category_id' => 3, 'price' => 3800, 'stock' => 400, 'weight_gram' => 45, 'min_order' => 10, 'sold_count' => 280, 'rating_avg' => 4.30, 'rating_count' => 8],
            ['name' => 'Spatula Cream Mini', 'category_id' => 4, 'price' => 250, 'stock' => 2000, 'weight_gram' => 3, 'min_order' => 50, 'sold_count' => 3500, 'rating_avg' => 4.50, 'rating_count' => 35, 'is_featured' => true],
            ['name' => 'Shrink Seal Pot Cream', 'category_id' => 4, 'price' => 150, 'stock' => 5000, 'weight_gram' => 1, 'min_order' => 100, 'sold_count' => 8000, 'rating_avg' => 4.80, 'rating_count' => 40],
            ['name' => 'Inner Lid Pot Cream', 'category_id' => 4, 'price' => 200, 'stock' => 3000, 'weight_gram' => 2, 'min_order' => 50, 'sold_count' => 2500, 'rating_avg' => 4.60, 'rating_count' => 18],
            ['name' => 'Label Sticker Custom', 'category_id' => 4, 'price' => 500, 'stock' => 1000, 'weight_gram' => 1, 'min_order' => 100, 'sold_count' => 1500, 'rating_avg' => 4.45, 'rating_count' => 12],
            ['name' => 'Sendok Obat 5ml', 'category_id' => 5, 'price' => 180, 'stock' => 3000, 'weight_gram' => 3, 'min_order' => 50, 'sold_count' => 4200, 'rating_avg' => 4.75, 'rating_count' => 28],
            ['name' => 'Sendok Obat 10ml Premium', 'category_id' => 5, 'price' => 250, 'stock' => 2000, 'weight_gram' => 5, 'min_order' => 50, 'sold_count' => 3100, 'rating_avg' => 4.60, 'rating_count' => 20],
            ['name' => 'Sendok Takar Obat Set', 'category_id' => 5, 'price' => 450, 'stock' => 1500, 'weight_gram' => 8, 'min_order' => 20, 'sold_count' => 1800, 'rating_avg' => 4.55, 'rating_count' => 15, 'is_discount' => true, 'discount_percent' => 10],
        ];

        $colors = ['Putih Transparan', 'Hijau', 'Merah', 'Kuning', 'Orange', 'Biru', 'Pink', 'Ungu'];
        $colorCodes = ['#f5f5f5', '#4CAF50', '#F44336', '#FFEB3B', '#FF9800', '#2196F3', '#E91E63', '#9C27B0'];

        foreach ($products as $p) {
            $product = Product::create([
                'name' => $p['name'],
                'slug' => Str::slug($p['name']) . '-' . Str::random(5),
                'category_id' => $p['category_id'],
                'description' => 'Produk kemasan plastik berkualitas tinggi dari UR-PLASTIC. ' . $p['name'] . ' diproduksi dengan bahan plastik food grade yang aman dan tahan lama. Cocok untuk kebutuhan kosmetik dan medis.',
                'price' => $p['price'],
                'stock' => $p['stock'],
                'weight_gram' => $p['weight_gram'],
                'min_order' => $p['min_order'],
                'condition' => 'baru',
                'is_active' => true,
                'is_featured' => $p['is_featured'] ?? false,
                'is_discount' => $p['is_discount'] ?? false,
                'discount_percent' => $p['discount_percent'] ?? null,
                'sold_count' => $p['sold_count'],
                'rating_avg' => $p['rating_avg'],
                'rating_count' => $p['rating_count'],
            ]);

            // Create placeholder image
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => ProductImage::PLACEHOLDER_PATH,
                'is_primary' => true,
                'order_number' => 0,
            ]);

            // Create variants for certain products
            if ($product->category_id <= 3) {
                foreach (array_slice($colors, 0, rand(4, 8)) as $ci => $color) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'color_name' => $color,
                        'color_code' => $colorCodes[$ci],
                        'stock' => rand(20, 100),
                    ]);
                }
            }
        }

        // Create sample orders
        for ($i = 0; $i < 5; $i++) {
            $user = $users[array_rand($users)];
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'UR-' . now()->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'recipient_name' => $user->full_name,
                'email' => $user->email,
                'phone' => $user->phone ?? '08123456789',
                'address' => 'Jl. Contoh No. ' . ($i + 1),
                'city' => 'Tangerang',
                'province' => 'Banten',
                'postal_code' => '15710',
                'shipping_method' => ['jnt', 'jne', 'sicepat'][rand(0, 2)],
                'shipping_cost' => [15000, 10000, 25000][rand(0, 2)],
                'subtotal' => 50000 + ($i * 10000),
                'total' => 65000 + ($i * 10000),
                'payment_method' => ['bca_va', 'bri_va', 'qris'][rand(0, 2)],
                'payment_status' => $i < 3 ? 'paid' : 'pending',
                'order_status' => ['delivered', 'delivered', 'shipped', 'processing', 'pending'][$i],
                'paid_at' => $i < 3 ? now()->subDays($i) : null,
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
            ]);

            $product = Product::inRandomOrder()->first();
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'quantity' => rand(10, 50),
                'subtotal' => $order->subtotal,
            ]);
        }

        // Reviews
        $deliveredOrders = Order::where('order_status', 'delivered')->get();
        foreach ($deliveredOrders as $order) {
            $item = $order->items->first();
            if ($item) {
                Review::create([
                    'user_id' => $order->user_id,
                    'product_id' => $item->product_id,
                    'order_id' => $order->id,
                    'rating' => rand(4, 5),
                    'comment' => ['Produk berkualitas tinggi, sangat puas!', 'Kemasan rapi, pengiriman cepat. Recommended!', 'Kualitas plastik sangat bagus, sesuai deskripsi.'][rand(0, 2)],
                ]);
            }
        }

        // Notifications
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Selamat Datang di UR-PLASTIC!',
                'message' => 'Terima kasih telah bergabung. Temukan produk kemasan plastik berkualitas untuk kebutuhan Anda.',
                'type' => 'system',
            ]);
        }

        Notification::create([
            'user_id' => null,
            'title' => 'Promo Spesial! Diskon 5%',
            'message' => 'Gunakan kode URPLASTIC untuk mendapatkan diskon 5% pada pembelian Anda!',
            'type' => 'promotions',
        ]);

        // Promo
        Promo::create([
            'code' => 'URPLASTIC',
            'description' => 'Dapatkan diskon 5%',
            'discount_type' => 'percent',
            'discount_value' => 5,
            'min_purchase' => 0,
            'max_discount' => 50000,
            'is_active' => true,
            'expired_at' => now()->addMonths(6),
        ]);
    }
}
