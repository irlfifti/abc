<?php

namespace Database\Seeders;

use App\Models\RepairStatus;
use Illuminate\Database\Seeder;

class RepairStatusSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Новая', 'slug' => 'new', 'sort_order' => 10],
            ['name' => 'В работе', 'slug' => 'in-progress', 'sort_order' => 20],
            ['name' => 'Ожидает запчасти', 'slug' => 'waiting-parts', 'sort_order' => 30],
            ['name' => 'Готово', 'slug' => 'done', 'sort_order' => 40],
            ['name' => 'Отменено', 'slug' => 'cancelled', 'sort_order' => 50],
        ];

        foreach ($rows as $row) {
            RepairStatus::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}

