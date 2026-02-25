<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::truncate(); // hapus dulu biar tidak dobel

        $products = [
            ['name' => 'Bayam', 'price' => 3000, 'stock' => 20, 'image' => 'bayam.jpeg'],
            ['name' => 'Wortel', 'price' => 5000, 'stock' => 15, 'image' => 'wortel.jpg'],
            ['name' => 'Tomat', 'price' => 4000, 'stock' => 30, 'image' => 'tomat.jpg'],
            ['name' => 'Kentang', 'price' => 6000, 'stock' => 25, 'image' => 'kentang.jpg'],
            ['name' => 'Cabai', 'price' => 8000, 'stock' => 20, 'image' => 'cabai.jpg'],
            ['name' => 'Bawang Merah', 'price' => 7000, 'stock' => 18, 'image' => 'bawang_merah.jpg'],
            ['name' => 'Bawang Putih', 'price' => 7500, 'stock' => 18, 'image' => 'bawang_putih.jpg'],
            ['name' => 'Jagung', 'price' => 4500, 'stock' => 22, 'image' => 'jagung.jpg'],
            ['name' => 'Terong', 'price' => 3500, 'stock' => 20, 'image' => 'terong.jpg'],
            ['name' => 'Timun', 'price' => 3000, 'stock' => 25, 'image' => 'timun.jpg'],
            ['name' => 'Kubis', 'price' => 5000, 'stock' => 17, 'image' => 'kubis.jpg'],
            ['name' => 'Brokoli', 'price' => 9000, 'stock' => 12, 'image' => 'brokoli.jpg'],
            ['name' => 'Paprika', 'price' => 10000, 'stock' => 10, 'image' => 'paprika.jpg'],
            ['name' => 'Selada', 'price' => 4000, 'stock' => 20, 'image' => 'selada.jpg'],
            ['name' => 'Kangkung', 'price' => 3000, 'stock' => 25, 'image' => 'kangkung.jpg'],
            ['name' => 'Sawi', 'price' => 3500, 'stock' => 20, 'image' => 'sawi.jpg'],
            ['name' => 'Labu', 'price' => 6000, 'stock' => 15, 'image' => 'labu.jpg'],
            ['name' => 'Pare', 'price' => 4000, 'stock' => 14, 'image' => 'pare.jpg'],
            ['name' => 'Daun Bawang', 'price' => 3000, 'stock' => 20, 'image' => 'daun_bawang.jpg'],
            ['name' => 'Seledri', 'price' => 2500, 'stock' => 20, 'image' => 'seledri.jpg'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}