<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createFromCart(User $user, Cart $cart, array $customer, string $dispatchType): Order
    {
        return DB::transaction(function () use ($user, $cart, $customer, $dispatchType) {
            $cart->load(['items.variant.product', 'branch']);

            if ($cart->items->isEmpty()) {
                throw new \RuntimeException('Cart is empty.');
            }

            $order = Order::create([
                'user_id' => $user->id,
                'branch_id' => $cart->branch_id,
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . $user->id,
                'status' => OrderStatus::Solicitud->value,
                'subtotal' => 0,
                'discount_total' => 0,
                'tax_total' => 0,
                'shipping_total' => 0,
                'total' => 0,
                'currency' => $cart->currency,
                'customer_name' => $customer['name'],
                'customer_phone' => $customer['phone'] ?? null,
                'customer_email' => $customer['email'] ?? null,
                'dispatch_type' => $dispatchType,
                'notes' => $customer['notes'] ?? null,
            ]);

            $subtotal = 0;

            foreach ($cart->items as $cartItem) {
                $lineTotal = $cartItem->unit_price * $cartItem->quantity;
                $subtotal += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->variant->product_id,
                    'product_variant_id' => $cartItem->product_variant_id,
                    'product_name' => $cartItem->variant->product->name,
                    'sku' => $cartItem->variant->sku,
                    'specification' => $cartItem->specification,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->unit_price,
                    'discount_total' => 0,
                    'tax_total' => 0,
                    'total' => $lineTotal,
                ]);

                app(InventoryService::class)->reserve(
                    $cart->branch_id,
                    $cartItem->product_variant_id,
                    $cartItem->quantity,
                    $user,
                    'Reservation from order creation',
                    Order::class,
                    $order->id
                );
            }

            $order->update([
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'status' => OrderStatus::Reservado->value,
            ]);

            $cart->items()->delete();
            $cart->update(['status' => 'converted']);

            return $order->load('items', 'payment', 'dispatch');
        });
    }
}
