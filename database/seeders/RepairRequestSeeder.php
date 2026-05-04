<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\Master;
use App\Models\RepairRequest;
use App\Models\RepairStatus;
use Illuminate\Database\Seeder;

class RepairRequestSeeder extends Seeder
{
    public function run(): void
    {
        $statusNew = RepairStatus::query()->where('slug', 'new')->first();
        $statusInProgress = RepairStatus::query()->where('slug', 'in-progress')->first();
        $statusDone = RepairStatus::query()->where('slug', 'done')->first();

        $smartphones = DeviceCategory::query()->where('slug', 'smartphones')->first();
        $laptops = DeviceCategory::query()->where('slug', 'laptops')->first();

        $iphone = Device::query()->where('slug', 'iphone')->first();
        $windowsLaptop = Device::query()->where('slug', 'windows-laptop')->first();

        $ivan = Master::query()->where('email', 'ivan@example.com')->first();
        $maria = Master::query()->where('email', 'maria@example.com')->first();

        if (! $statusNew || ! $statusInProgress || ! $statusDone) {
            return;
        }

        RepairRequest::query()->create([
            'customer_name' => 'Сергей',
            'customer_phone' => '+7 (999) 000-00-01',
            'customer_email' => 'sergey@example.com',
            'message' => 'Разбит экран, нужна замена.',
            'device_category_id' => $smartphones?->id,
            'device_id' => $iphone?->id,
            'repair_status_id' => $statusNew->id,
            'master_id' => null,
        ]);

        RepairRequest::query()->create([
            'customer_name' => 'Ольга',
            'customer_phone' => '+7 (999) 000-00-02',
            'customer_email' => 'olga@example.com',
            'message' => 'Ноутбук сильно греется и шумит.',
            'device_category_id' => $laptops?->id,
            'device_id' => $windowsLaptop?->id,
            'repair_status_id' => $statusInProgress->id,
            'master_id' => $ivan?->id,
        ]);

        RepairRequest::query()->create([
            'customer_name' => 'Павел',
            'customer_phone' => '+7 (999) 000-00-03',
            'customer_email' => null,
            'message' => 'Восстановление данных после сбоя.',
            'device_category_id' => $smartphones?->id,
            'device_id' => null,
            'repair_status_id' => $statusDone->id,
            'master_id' => $maria?->id,
        ]);
    }
}

