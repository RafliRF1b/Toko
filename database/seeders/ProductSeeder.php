<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::pluck('id')->values();

        if ($categoryIds->isEmpty()) {
            $this->command->error('Kategori masih kosong. Jalankan dulu: php artisan db:seed --class=CategorySeeder');
            return;
        }

        $units = ['pcs', 'bungkus', 'botol', 'kg'];

        for ($i = 1; $i <= 30; $i++) {
            $stock = match (true) {
                $i % 5 === 0 => 0,              // habis
                $i % 5 === 1 => rand(1, 9),     // menipis
                default      => rand(10, 100),  // aman
            };

            Product::updateOrCreate(
                ['code' => sprintf('UJI-%03d', $i)],
                [
                    'category_id' => $categoryIds[($i - 1) % $categoryIds->count()],
                    'name'        => "Produk Uji {$i}",
                    'unit'        => $units[($i - 1) % count($units)],
                    'price'       => rand(5, 50) * 1000,
                    'stock'       => $stock,
                ]
            );
        }
    }
}