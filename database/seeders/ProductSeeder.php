<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan updateOrCreate agar tidak duplikat jika dijalankan berkali-kali
        Product::updateOrCreate(
            ['name' => 'Kopi Kapal Api 165g'], // Cek berdasarkan nama
            ['stock' => 50, 'price' => 15000]
        );

        Product::updateOrCreate(
            ['name' => 'Indomie Goreng'],
            ['stock' => 100, 'price' => 3500]
        );
    }
}