<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Bersihkan tabel terlebih dahulu
        DB::statement('PRAGMA foreign_keys = OFF;');
        DB::table('order_items')->truncate();
        DB::table('messages')->truncate();
        DB::table('orders')->truncate();
        DB::table('products')->truncate();
        DB::table('users')->truncate();
        DB::statement('PRAGMA foreign_keys = ON;');

        // 2. Buat akun default
        User::create([
            'name'     => 'Admin Ramay',
            'email'    => 'admin@ramay.com',
            'phone'    => '08123456789',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Customer Demo',
            'email'    => 'customer@ramay.com',
            'phone'    => '08987654321',
            'password' => Hash::make('customer123'),
            'role'     => 'customer',
        ]);

        // 2. Buat Produk Awal
        $products = [
            [
                'name' => 'Tas Ransel Ceri Pastel',
                'description' => 'Tas ransel anak yang ceria dengan motif ceri pastel. Bahan cordura tahan air, jahitan double-stitch, cocok untuk sekolah PAUD/TK.',
                'price' => 125000,
                'image_url' => 'ransel_ceri.jpg',
                'category' => 'Tas Anak',
                'stock_type' => 'ready',
                'stock' => 50,
            ],
            [
                'name' => 'Tas Bekal Owl Thermos',
                'description' => 'Tas bekal anak dengan lapisan insulasi penahan panas/dingin. Motif burung hantu lucu dengan kantong botol di bagian samping.',
                'price' => 75000,
                'image_url' => 'bekal_owl.jpg',
                'category' => 'Tas Anak',
                'stock_type' => 'ready',
                'stock' => 30,
            ],
            [
                'name' => 'Sling Bag Dino Hijau',
                'description' => 'Tas selempang anak bentuk dinosaurus mini. Ringan, tali yang nyaman, cocok untuk membawa mainan kecil atau tisu saat bepergian.',
                'price' => 65000,
                'image_url' => 'sling_dino.jpg',
                'category' => 'Tas Anak',
                'stock_type' => 'ready',
                'stock' => 20,
            ],
            [
                'name' => 'Tas Souvenir Ultah Custom',
                'description' => 'Tas souvenir ulang tahun anak yang terbuat dari bahan kanvas premium. Desain nama, karakter, dan warna bisa dikustomisasi penuh.',
                'price' => 15000,
                'image_url' => 'souvenir_ultah.jpg',
                'category' => 'Tas Custom Souvenir',
                'stock_type' => 'preorder',
                'stock' => 0,
                'min_order' => 20,
            ],
            [
                'name' => 'Pouch Aqiqah Serut Custom',
                'description' => 'Pouch serut berbahan blacu/kanvas lembut dengan cetakan kustom untuk acara syukuran, aqiqah, atau pernikahan.',
                'price' => 12000,
                'image_url' => 'pouch_aqiqah.jpg',
                'category' => 'Tas Custom Souvenir',
                'stock_type' => 'preorder',
                'stock' => 0,
                'min_order' => 20,
            ],
            [
                'name' => 'Botol Minum BPA Free Custom',
                'description' => 'Botol minum anak 500ml tahan banting, BPA Free. Bisa diukir nama anak secara kustom.',
                'price' => 45000,
                'image_url' => 'botol_custom.jpg',
                'category' => 'Tas Anak',
                'stock_type' => 'preorder',
                'stock' => 0,
            ],
            [
                'name' => 'Kotak Pensil Kanvas Custom',
                'description' => 'Tempat pensil anak berbahan kanvas tebal dengan nama kustom pembeli. Resleting premium antirugi.',
                'price' => 35000,
                'image_url' => 'kotak_pensil.jpg',
                'category' => 'Tas Anak',
                'stock_type' => 'ready',
                'stock' => 15,
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }

        // 3. Masukkan Transaksi Historis Mock (Menggunakan DB secara langsung agar tidak memicu Model Observers)
        // Kita mendefinisikan kombinasi itemset untuk melatih rekomendasi Apriori
        $mockTransactions = [
            // T1: Tas Souvenir Ultah (4) + Pouch Aqiqah (5)
            [4, 5],
            // T2: Tas Souvenir Ultah (4) + Pouch Aqiqah (5) + Kotak Pensil (7)
            [4, 5, 7],
            // T3: Tas Souvenir Ultah (4) + Kotak Pensil (7)
            [4, 7],
            // T4: Tas Ransel Ceri (1) + Tas Bekal Owl (2) + Botol Minum (6)
            [1, 2, 6],
            // T5: Tas Ransel Ceri (1) + Tas Bekal Owl (2)
            [1, 2],
            // T6: Tas Ransel Ceri (1) + Botol Minum (6)
            [1, 6],
            // T7: Sling Bag Dino (3) + Botol Minum (6)
            [3, 6],
            // T8: Tas Ransel Ceri (1) + Tas Bekal Owl (2) + Botol Minum (6) + Kotak Pensil (7)
            [1, 2, 6, 7],
            // T9: Tas Souvenir Ultah (4) + Pouch Aqiqah (5) + Botol Minum (6)
            [4, 5, 6],
            // T10: Tas Souvenir Ultah (4) + Pouch Aqiqah (5)
            [4, 5],
            // T11: Tas Ransel Ceri (1) + Tas Bekal Owl (2) + Botol Minum (6)
            [1, 2, 6],
        ];

        $names = ['Ahmad', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Gita', 'Hadi', 'Indah', 'Joko', 'Kiki'];

        foreach ($mockTransactions as $index => $itemIds) {
            $customerName = $names[$index] ?? 'Customer ' . ($index + 1);
            
            // Hitung total harga
            $totalPrice = 0;
            $itemsToInsert = [];
            
            foreach ($itemIds as $id) {
                $pObj = Product::find($id);
                if ($pObj) {
                    $qty = ($pObj->category === 'Tas Custom Souvenir') ? 30 : 1; // Souvenir biasanya pesan banyak
                    $price = $pObj->price;
                    $totalPrice += $price * $qty;
                    
                    $itemsToInsert[] = [
                        'product_id' => $id,
                        'quantity' => $qty,
                        'price' => $price,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            // Insert Order
            $orderId = DB::table('orders')->insertGetId([
                'customer_name' => $customerName,
                'user_id' => 2, // Terhubung dengan Demo Customer (customer@ramay.com)
                'status' => 'Dikirim', // Transaksi selesai/dikirim
                'resi_number' => 'REG-' . rand(100000000, 999999999),
                'custom_name' => ($index % 2 === 0) ? 'Kustom Nama ' . $customerName : null,
                'design_reference' => null,
                'bag_color' => ($index % 2 === 0) ? 'Biru Pastel' : 'Peach Hangat',
                'notes' => 'Pemesanan historis untuk data rekomendasi.',
                'shipping_cost' => 20000,
                'payment_status' => 'lunas',
                'payment_method' => 'transfer_manual',
                'payment_type' => 'full',
                'bukti_transfer' => 'seed_bukti.jpg',
                'total_price' => $totalPrice + 20000,
                'created_at' => now()->subDays(12 - $index), // Tanggal bertahap di masa lalu
                'updated_at' => now()->subDays(12 - $index),
            ]);

            // Insert Order Items
            foreach ($itemsToInsert as $item) {
                $item['order_id'] = $orderId;
                DB::table('order_items')->insert($item);
            }
        }
    }
}
