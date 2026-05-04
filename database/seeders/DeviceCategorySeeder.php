<?php

namespace Database\Seeders;

use App\Models\DeviceCategory;
use Illuminate\Database\Seeder;

class DeviceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Смартфоны', 'slug' => 'smartphones', 'sort_order' => 10, 'is_active' => true],
            ['name' => 'Ноутбуки', 'slug' => 'laptops', 'sort_order' => 20, 'is_active' => true],
            ['name' => 'Планшеты', 'slug' => 'tablets', 'sort_order' => 30, 'is_active' => true],
        ];

        foreach ($rows as $row) {
            DeviceCategory::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}

