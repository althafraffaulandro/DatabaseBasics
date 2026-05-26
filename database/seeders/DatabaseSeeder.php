<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Models\User;

class DatabaseSeeder extends Seeder {
    public function run(): void {

        // User contoh
        User::firstOrCreate(
            ['email' => 'siti@rumah.com'],
            [
                'name'     => 'Siti Nurhaliza',
                'password' => bcrypt('rahasia123'),
            ]
        );

        // === 5 CATEGORY ===
        $categoryData = [
            ['name' => 'Dapur',      'description' => 'Peralatan masak dan makan'],
            ['name' => 'Kamar Tidur', 'description' => 'Kasur, bantal, sprei'],
            ['name' => 'Kebersihan',  'description' => 'Sabun, detergen, alat bersih'],
            ['name' => 'Dekorasi',    'description' => 'Hiasan dinding dan meja'],
            ['name' => 'Furnitur',    'description' => 'Meja, kursi, lemari'],
        ];
        foreach ($categoryData as $cat) {
            Category::create($cat);
        }

        // === 10 TAG ===
        $tagNames = [
            'promo', 'baru', 'terlaris', 'diskon', 'stokTerbatas',
            'impor', 'lokalUMKM', 'premium', 'hemat', 'flashSale'
        ];
        $tags = collect($tagNames)
            ->map(fn($n) => Tag::create(['name' => $n]));

        // === 20 PRODUCT (4 per category) ===
        $produkData = [
            'Dapur' => [
                ['Wajan Anti Lengket 28cm',   185000,  25],
                ['Rice Cooker 1.8L Miyako',   320000,  12],
                ['Set Pisau Dapur 5 Pcs',      145000,  30],
                ['Blender Plastik Philips',    275000,  0],
            ],
            'Kamar Tidur' => [
                ['Bantal Tidur Memory Foam',   220000,  40],
                ['Sprei King Size 180x200',    195000,  18],
                ['Guling Dakron Premium',      115000,  35],
                ['Selimut Fleece Tebal',       165000,  22],
            ],
            'Kebersihan' => [
                ['Detergen Bubuk Attack 1kg',  32000,   80],
                ['Sabun Cuci Piring Sunlight', 18500,   100],
                ['Pel Lantai Rotari',          95000,   15],
                ['Sapu Lidi + Pengki Set',     45000,   0],
            ],
            'Dekorasi' => [
                ['Pot Bunga Keramik Putih',    87000,   20],
                ['Jam Dinding Minimalis',      125000,  14],
                ['Lukisan Canvas Abstract',    210000,  8],
                ['Lampu Tidur LED Sentuh',     78000,   45],
            ],
            'Furnitur' => [
                ['Meja Belajar Lipat',         650000,  6],
                ['Kursi Gaming Ergonomis',     1850000, 3],
                ['Lemari Pakaian 3 Pintu',     2400000, 0],
                ['Rak Buku Minimalis 5 Susun', 475000,  9],
            ],
        ];

        Category::all()->each(function ($cat) use ($produkData, $tags) {
            foreach ($produkData[$cat->name] as [$nama, $harga, $stok]) {
                $produk = Product::create([
                    'category_id' => $cat->id,
                    'name'        => $nama,
                    'price'       => $harga,
                    'stock'       => $stok,
                ]);
                $produk->tags()->attach(
                    $tags->random(rand(2, 3))->pluck('id')
                );
            }
        });
    }
}