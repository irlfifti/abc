<?php

namespace Database\Seeders;

use App\Models\DeviceCategory;
use App\Models\Master;
use Illuminate\Database\Seeder;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Иван Петров', 'phone' => '+7 (900) 111-11-11', 'email' => 'ivan@example.com', 'is_active' => true],
            ['name' => 'Мария Смирнова', 'phone' => '+7 (900) 222-22-22', 'email' => 'maria@example.com', 'is_active' => true],
            ['name' => 'Алексей Кузнецов', 'phone' => '+7 (900) 333-33-33', 'email' => 'alexey@example.com', 'is_active' => true],
        ];

        $masters = [];
        foreach ($rows as $row) {
            $masters[] = Master::query()->updateOrCreate(['email' => $row['email']], $row);
        }

        $smartphones = DeviceCategory::query()->where('slug', 'smartphones')->first();
        $laptops = DeviceCategory::query()->where('slug', 'laptops')->first();
        $tablets = DeviceCategory::query()->where('slug', 'tablets')->first();

        if (! $smartphones || ! $laptops || ! $tablets) {
            return;
        }

        $masters[0]->categories()->sync([$smartphones->id, $laptops->id]);
        $masters[1]->categories()->sync([$smartphones->id, $tablets->id]);
        $masters[2]->categories()->sync([$laptops->id, $tablets->id]);
    }
}

