<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
           'name' => 'Bubur Kacang Kuning',
           'description' => 'Bubur Kacang Kuning adalah bubur yang dibuat dari kacang kuning',
           'category' => 'Makanan',
           'foto' => 'download (1).jpg',
           'price' => 15000,
           'stock' => 10,
        ]);

        Product::create([
            'name' => 'Bubur Kacang Hijau',
            'description' => 'Bubur Kacang Hijau adalah bubur yang dibuat dari kacang hijau',
            'category' => 'Makanan',
            'foto' => 'download.jpg',
            'price' => 15000,
            'stock' => 10,
         ]);

        Product::create([
            'name' => 'Topi',
            'description' => 'Topi adalah sepatu yang digunakan untuk melindungi kepala',
            'category' => 'Aksesoris',
            'foto' => 'download (2).jpg',
            'price' => 20000,
            'stock' => 10,
         ]);

        Product::create([
            'name' => 'Kacamata',
            'description' => 'Kacamata adalah alat yang digunakan untuk melindungi mata',
            'category' => 'Aksesoris',
            'foto' => 'download (3).jpg',
            'price' => 20000,
            'stock' => 10,
         ]);
    }
}
