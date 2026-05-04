<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_email',
        'message',
        'device_category_id',
        'device_id',
        'repair_status_id',
        'master_id',
    ];

    protected $casts = [
        'device_category_id' => 'integer',
        'device_id' => 'integer',
        'repair_status_id' => 'integer',
        'master_id' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(DeviceCategory::class, 'device_category_id');
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(RepairStatus::class, 'repair_status_id');
    }

    public function master(): BelongsTo
    {
        return $this->belongsTo(Master::class);
    }
}

