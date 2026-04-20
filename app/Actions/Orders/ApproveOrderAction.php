<?php

namespace App\Actions\Orders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;

class ApproveOrderAction
{
    public function __construct(private readonly InventoryService $inventoryService)
    {
    }

    public function execute(Order $order, User $actor): Order
    {
        return DB::transaction(function () use ($order, $actor) {
            $order = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);

            if ($order->status !== OrderStatus::Reservado->value) {
                throw new \RuntimeException('Order cannot be approved.');
            }

            foreach ($order->items as $item) {
                $this->inventoryService->saleOut(
                    $order->branch_id,
                    $item->product_variant_id,
                    $item->quantity,
                    $actor,
                    'Order approved',
                    Order::class,
                    $order->id
                );
            }

            $order->update(['status' => OrderStatus::Aprobado->value]);

            return $order;
        });
    }
}
