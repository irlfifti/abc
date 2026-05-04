<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_device_category', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('master_id')->constrained('masters')->cascadeOnDelete();
            $table->foreignId('device_category_id')->constrained('device_categories')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['master_id', 'device_category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_device_category');
    }
};

