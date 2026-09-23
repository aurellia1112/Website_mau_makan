<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; //Tambahkan ini untuk menggunakan DB facade

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('food')->insert([
            [
                'name' => 'Nasi Goreng',
                'category' => 'Makanan',
                'price' => 25000,
                'description' => 'Nasi goreng spesial dengan telur, ayam suwir, dan kerupuk',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mie Goreng',
                'category' => 'Makanan',
                'price' => 28000,
                'description' => 'Mie goreng spesial dengan udang dan cumi.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Es Teh Manis',
                'category' => 'Minuman',
                'price' => 5000,
                'description' => 'Es teh manis segar.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jus Apel',
                'category' => 'Minuman',
                'price' => 7000,
                'description' => 'Es Apel segar.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jus Jeruk',
                'category' => 'Minuman',
                'price' => 7000,
                'description' => 'Es Jeruk segar dengan perasan jeruk asli.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pisang Goreng',
                'category' => 'Cemilan',
                'price' => 15000,
                'description' => 'Pisang goreng renyah dengan taburan gula halus.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kentang Goreng',
                'category' => 'Cemilan',
                'price' => 12000,
                'description' => 'Kentang goreng renyah dengan saus keju.',
                'image' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
