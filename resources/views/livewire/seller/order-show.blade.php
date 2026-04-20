<div class="space-y-6">
    <x-ui.card>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-600">Order detail</p>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $order->order_number }}</h1>
            </div>
            <button onclick="window.print()" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Print</button>
        </div>
    </x-ui.card>

    <div class="grid gap-4 lg:grid-cols-3">
        <x-ui.card class="lg:col-span-2">
            <div class="space-y-3">
                @foreach ($order->items as $item)
                    <div class="rounded-xl border border-slate-200 p-4">
                        <div class="font-medium text-slate-900">{{ $item->product_name }}</div>
                        <div class="text-sm text-slate-500">SKU: {{ $item->sku }} · Qty: {{ $item->quantity }}</div>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Status</span><span class="font-medium">{{ $order->status }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Total</span><span class="font-medium">${{ number_format($order->total, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Branch</span><span class="font-medium">{{ $order->branch?->name }}</span></div>
            </div>
        </x-ui.card>
    </div>
</div>
