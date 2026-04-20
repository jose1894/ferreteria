<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\InventoryStock;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function stockFor(int $branchId, int $variantId): InventoryStock
    {
        return InventoryStock::query()->firstOrCreate(
            ['branch_id' => $branchId, 'product_variant_id' => $variantId],
            ['stock_on_hand' => 0, 'reserved_stock' => 0, 'reorder_point' => 0]
        );
    }

    public function available(int $branchId, int $variantId): int
    {
        $stock = $this->stockFor($branchId, $variantId);

        return max(0, $stock->stock_on_hand - $stock->reserved_stock);
    }

    public function reserve(int $branchId, int $variantId, int $quantity, ?User $actor, string $reason, string $referenceType, ?int $referenceId): void
    {
        DB::transaction(function () use ($branchId, $variantId, $quantity, $actor, $reason, $referenceType, $referenceId) {
            $stock = InventoryStock::query()
                ->where('branch_id', $branchId)
                ->where('product_variant_id', $variantId)
                ->lockForUpdate()
                ->firstOrFail();

            if (($stock->stock_on_hand - $stock->reserved_stock) < $quantity) {
                throw new \RuntimeException('Insufficient stock.');
            }

            $stock->increment('reserved_stock', $quantity);

            InventoryMovement::create([
                'branch_id' => $branchId,
                'product_variant_id' => $variantId,
                'movement_type' => 'reservation',
                'quantity' => $quantity,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'notes' => $reason,
                'created_by' => $actor?->id,
            ]);
        });
    }

    public function release(int $branchId, int $variantId, int $quantity, ?User $actor, string $reason, string $referenceType, ?int $referenceId): void
    {
        DB::transaction(function () use ($branchId, $variantId, $quantity, $actor, $reason, $referenceType, $referenceId) {
            $stock = InventoryStock::query()
                ->where('branch_id', $branchId)
                ->where('product_variant_id', $variantId)
                ->lockForUpdate()
                ->firstOrFail();

            $stock->reserved_stock = max(0, $stock->reserved_stock - $quantity);
            $stock->save();

            InventoryMovement::create([
                'branch_id' => $branchId,
                'product_variant_id' => $variantId,
                'movement_type' => 'reservation_release',
                'quantity' => $quantity,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'notes' => $reason,
                'created_by' => $actor?->id,
            ]);
        });
    }

    public function saleOut(int $branchId, int $variantId, int $quantity, ?User $actor, string $reason, string $referenceType, ?int $referenceId): void
    {
        DB::transaction(function () use ($branchId, $variantId, $quantity, $actor, $reason, $referenceType, $referenceId) {
            $stock = InventoryStock::query()
                ->where('branch_id', $branchId)
                ->where('product_variant_id', $variantId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($stock->stock_on_hand < $quantity) {
                throw new \RuntimeException('Insufficient stock.');
            }

            $stock->stock_on_hand -= $quantity;
            $stock->reserved_stock = max(0, $stock->reserved_stock - $quantity);
            $stock->save();

            InventoryMovement::create([
                'branch_id' => $branchId,
                'product_variant_id' => $variantId,
                'movement_type' => 'sale_out',
                'quantity' => $quantity,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'notes' => $reason,
                'created_by' => $actor?->id,
            ]);
        });
    }

    public function reversal(int $branchId, int $variantId, int $quantity, ?User $actor, string $reason, string $referenceType, ?int $referenceId): void
    {
        $stock = $this->stockFor($branchId, $variantId);

        $stock->stock_on_hand += $quantity;
        $stock->save();

        InventoryMovement::create([
            'branch_id' => $branchId,
            'product_variant_id' => $variantId,
            'movement_type' => 'sale_reversal',
            'quantity' => $quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $reason,
            'created_by' => $actor?->id,
        ]);
    }
}
