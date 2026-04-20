<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;

class CancelOrderAction
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function execute(Order $order, User $actor): Order
    {
        return DB::transaction(function () use ($order, $actor) {
            $order = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);

            if (in_array($order->status, [OrderStatus::Anulado->value, OrderStatus::Finalizado->value], true)) {
                throw new \RuntimeException('Order cannot be cancelled.');
            }

            foreach ($order->items as $item) {
                if ($order->status === OrderStatus::Reservado->value) {
                    $this->inventoryService->release($order->branch_id, $item->product_variant_id, $item->quantity, $actor, 'Order cancelled', Order::class, $order->id);
                } else {
                    $this->inventoryService->reversal($order->branch_id, $item->product_variant_id, $item->quantity, $actor, 'Order cancelled after approval', Order::class, $order->id);
                }
            }

            $order->update([
                'status' => OrderStatus::Anulado->value,
                'cancelled_at' => now(),
                'cancelled_by' => $actor->id,
                'cancellation_reason' => 'Cancelled by admin',
            ]);

            return $order;
        });
    }
}
