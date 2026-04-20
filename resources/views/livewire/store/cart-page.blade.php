<div class="mx-auto max-w-5xl px-6 py-10">
    <h1 class="text-2xl font-semibold">Cart</h1>
    <div class="mt-4">
        <select wire:model.live="branchId" class="rounded border px-4 py-2">
            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mt-6 space-y-4">
        @foreach ($cart?->items ?? [] as $item)
            <div class="flex items-center justify-between rounded border p-4">
                <div>
                    <div class="font-medium">{{ $item->variant?->product?->name }}</div>
                    <div class="text-sm text-slate-500">{{ $item->variant?->sku }}</div>
                </div>
                <div>${{ number_format($item->unit_price * $item->quantity, 2) }}</div>
            </div>
        @endforeach
    </div>
    <a href="{{ route('seller.checkout') }}" class="mt-6 inline-block rounded bg-black px-4 py-2 text-white">Checkout</a>
</div>
