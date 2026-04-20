<div class="space-y-6">
    <x-ui.card>
        <h1 class="text-2xl font-semibold text-slate-900">My Orders</h1>
        <p class="mt-1 text-sm text-slate-500">Orders created from your assigned branches.</p>
    </x-ui.card>

    <div class="grid gap-4">
        @foreach ($orders as $order)
            <a href="{{ route('seller.orders.show', $order) }}">
                <x-ui.card class="hover:border-emerald-200 hover:shadow-md">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $order->order_number }}</div>
                            <div class="text-sm text-slate-500">{{ $order->status }}</div>
                        </div>
                        <div class="text-sm font-medium text-slate-700">${{ number_format($order->total, 2) }}</div>
                    </div>
                </x-ui.card>
            </a>
        @endforeach
    </div>
</div>
