<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public const DATA = [
        ['Kopi Gayo 250g', 65000, 12],
        ['Teh Melati 100g', 18000, 30],
        ['Gula Aren 500g', 32000, 20],
        ['Beras Pandan Wangi 5kg', 78000, 15],
        ['Minyak Goreng 2L', 38000, 25],
        ['Kecap Manis 600ml', 24000, 18],
        ['Sambal Bawang 200g', 27000, 22],
        ['Keripik Singkong Balado', 15000, 40],
        ['Rendang Kemasan 250g', 85000, 8],
        ['Madu Hutan 500ml', 120000, 6],
        ['Susu UHT 1L', 19000, 35],
        ['Mie Instan Goreng (5 pcs)', 16000, 50],
        ['Tepung Terigu 1kg', 14000, 28],
        ['Telur Ayam 1kg', 29000, 16],
        ['Kerupuk Udang 250g', 23000, 19],
        ['Bumbu Rendang Instan', 9000, 45],
        ['Cokelat Bubuk 200g', 36000, 10],
        ['Air Mineral 600ml (24 pcs)', 52000, 14],
        ['Abon Sapi 100g', 45000, 9],
        ['Kacang Mete 250g', 68000, 7],
        ['Dodol Garut 500g', 30000, 13],
        ['Bawang Goreng 100g', 21000, 24],
        ['Santan Kemasan 200ml', 8000, 60],
        ['Jahe Merah Instan', 26000, 17],
        ['Saus Sambal 340ml', 17000, 27],
    ];

    public function run(): void
    {
        foreach (self::DATA as [$nama, $harga, $stok]) {
            Product::create(compact('nama', 'harga', 'stok'));
        }
    }
}
