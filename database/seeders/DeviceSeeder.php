<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\DeviceCategory;
use Illuminate\Database\Seeder;

class DeviceSeeder extends Seeder
{
    public function run(): void
    {
        $smartphones = DeviceCategory::query()->where('slug', 'smartphones')->first();
        $laptops = DeviceCategory::query()->where('slug', 'laptops')->first();
        $tablets = DeviceCategory::query()->where('slug', 'tablets')->first();

        if (! $smartphones || ! $laptops || ! $tablets) {
            return;
        }

        $rows = [
            ['device_category_id' => $smartphones->id, 'name' => 'iPhone', 'slug' => 'iphone', 'is_active' => true],
            ['device_category_id' => $smartphones->id, 'name' => 'Android', 'slug' => 'android', 'is_active' => true],
            ['device_category_id' => $laptops->id, 'name' => 'MacBook', 'slug' => 'macbook', 'is_active' => true],
            ['device_category_id' => $laptops->id, 'name' => 'Windows ноутбук', 'slug' => 'windows-laptop', 'is_active' => true],
            ['device_category_id' => $tablets->id, 'name' => 'iPad', 'slug' => 'ipad', 'is_active' => true],
            ['device_category_id' => $tablets->id, 'name' => 'Android планшет', 'slug' => 'android-tablet', 'is_active' => true],
        ];

        foreach ($rows as $row) {
            Device::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}

