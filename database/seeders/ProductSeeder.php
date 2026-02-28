<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    for ($i=1; $i<=6; $i++) {
        Product::create([
            'name' => 'Produk '.$i,
            'description' => 'Deskripsi singkat produk '.$i.' yang menarik dan berkualitas.',
            'price' => rand(50000, 500000),
            'image' => 'https://picsum.photos/200/150?random='.$i,
        ]);
    }
}
}
