<?php

namespace App\Services;

use App\Enums\DispatchStatus;
use App\Models\Dispatch;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DispatchService
{
    public function update(Order $order, array $data, User $user): Dispatch
    {
        return DB::transaction(function () use ($order, $data, $user) {
            return Dispatch::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'type' => $data['type'],
                    'status' => $data['status'] ?? DispatchStatus::Pendiente,
                    'tracking_number' => $data['tracking_number'] ?? null,
                    'carrier' => $data['carrier'] ?? null,
                    'customer_name' => $data['customer_name'] ?? null,
                    'customer_phone' => $data['customer_phone'] ?? null,
                    'customer_address' => $data['customer_address'] ?? null,
                    'dispatched_at' => $data['dispatched_at'] ?? null,
                    'delivered_at' => $data['delivered_at'] ?? null,
                    'meta' => $data['meta'] ?? null,
                ]
            );
        });
    }
}
