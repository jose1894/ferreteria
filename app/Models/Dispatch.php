<?php

namespace App\Models;

use App\Enums\DispatchStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispatch extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'type', 'status', 'tracking_number', 'carrier', 'customer_name', 'customer_phone', 'customer_address', 'dispatched_at', 'delivered_at', 'meta'];

    protected function casts(): array
    {
        return ['status' => DispatchStatus::class, 'dispatched_at' => 'datetime', 'delivered_at' => 'datetime', 'meta' => 'array'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
