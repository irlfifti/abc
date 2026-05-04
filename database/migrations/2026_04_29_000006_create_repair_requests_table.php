<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repair_requests', function (Blueprint $table): void {
            $table->id();

            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->text('message');

            $table->foreignId('device_category_id')->nullable()->constrained('device_categories')->nullOnDelete();
            $table->foreignId('device_id')->nullable()->constrained('devices')->nullOnDelete();

            $table->foreignId('repair_status_id')->constrained('repair_statuses')->restrictOnDelete();
            $table->foreignId('master_id')->nullable()->constrained('masters')->nullOnDelete();

            $table->timestamps();

            $table->index(['repair_status_id', 'created_at']);
            $table->index(['master_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_requests');
    }
};

