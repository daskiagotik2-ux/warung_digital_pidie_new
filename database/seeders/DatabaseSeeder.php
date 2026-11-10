<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categoryData = [
            ['Makanan & Minuman', 'makanan-minuman', 'bi-cup-hot'],
            ['Kopi & Teh', 'kopi-teh', 'bi-cup'],
            ['Hasil Pertanian', 'hasil-pertanian', 'bi-flower1'],
            ['Kerajinan Tangan', 'kerajinan-tangan', 'bi-palette'],
            ['Fashion & Busana', 'fashion-busana', 'bi-handbag'],
            ['Produk Herbal', 'produk-herbal', 'bi-leaf'],
            ['Oleh-Oleh Khas Pidie', 'oleh-oleh-pidie', 'bi-gift'],
        ];
        foreach ($categoryData as [$name, $slug, $icon]) {
            Category::updateOrCreate(['slug' => $slug], ['name' => $name, 'icon' => $icon]);
        }

        $seller = User::updateOrCreate(
            ['email' => 'umkm@warungpidie.test'],
            ['name' => 'Cut Mutia', 'role' => 'seller', 'phone' => '081234567890', 'password' => Hash::make('password')]
        );
        $store = Store::updateOrCreate(
            ['user_id' => $seller->id],
            [
                'name' => 'Pusaka Rasa Pidie',
                'slug' => 'pusaka-rasa-pidie',
                'owner_name' => $seller->name,
                'description' => 'Cita rasa dan hasil bumi pilihan dari tangan keluarga Pidie.',
                'district' => 'Sigli',
            ]
        );

        $products = [
            ['Emping Melinjo Renyah', 'makanan-minuman', 'Sigli', 38000, 36, 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=800&q=85'],
            ['Kopi Arabika Tangse', 'kopi-teh', 'Tangse', 85000, 24, 'https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=800&q=85'],
            ['Beras Padi Sigupai 5 kg', 'hasil-pertanian', 'Mutiara', 92000, 30, 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=800&q=85'],
            ['Anyaman Pandan Pidie', 'kerajinan-tangan', 'Mutiara Timur', 125000, 12, 'https://images.unsplash.com/photo-1590736969955-71cc94901144?auto=format&fit=crop&w=800&q=85'],
            ['Pisang Sale Tradisional', 'oleh-oleh-pidie', 'Sakti', 45000, 42, 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?auto=format&fit=crop&w=800&q=85'],
            ['Madu Hutan Pidie 500 ml', 'produk-herbal', 'Padang Tiji', 110000, 18, 'https://images.unsplash.com/photo-1587049352851-8d4e89133924?auto=format&fit=crop&w=800&q=85'],
            ['Kue Adee Pidie', 'makanan-minuman', 'Sigli', 55000, 25, 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=800&q=85'],
            ['Tas Rajut Motif Aceh', 'kerajinan-tangan', 'Delima', 145000, 9, 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=800&q=85'],
        ];

        foreach ($products as $index => [$name, $categorySlug, $district, $price, $stock, $image]) {
            $productStore = $store;
            if ($district !== $store->district) {
                $districtSlug = Str::slug($district);
                $districtSeller = User::updateOrCreate(
                    ['email' => 'toko.'.$districtSlug.'@warungpidie.test'],
                    ['name' => 'Pelaku UMKM '.$district, 'role' => 'seller', 'password' => Hash::make('password')]
                );
                $productStore = Store::updateOrCreate(
                    ['user_id' => $districtSeller->id],
                    [
                        'name' => 'UMKM '.$district,
                        'slug' => 'umkm-'.$districtSlug,
                        'owner_name' => $districtSeller->name,
                        'description' => 'Produk pilihan dari pelaku usaha lokal '.$district.'.',
                        'district' => $district,
                    ]
                );
            }
            Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'store_id' => $productStore->id,
                    'category_id' => Category::where('slug', $categorySlug)->value('id'),
                    'name' => $name,
                    'description' => $name.' dibuat dan dipilih dengan teliti oleh pelaku UMKM lokal Pidie. Produk berkualitas untuk dinikmati bersama keluarga.',
                    'price' => $price,
                    'stock' => $stock,
                    'image' => $image,
                    'sold_count' => 0,
                    'is_featured' => $index < 4,
                ]
            );
        }

        User::updateOrCreate(
            ['email' => 'admin@warungpidie.test'],
            ['name' => 'Admin Warung Pidie', 'role' => 'admin', 'password' => Hash::make('password')]
        );
        User::updateOrCreate(
            ['email' => 'pembeli@warungpidie.test'],
            ['name' => 'Pembeli Pidie', 'role' => 'buyer', 'phone' => '081234567890', 'password' => Hash::make('password')]
        );

        $this->call(AddressSeeder::class);
    }
}
