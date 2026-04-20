<div class="space-y-6">
    <x-ui.page-header title="Orders" description="Review and act on customer orders." />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Order</x-ui.table-th>
                <x-ui.table-th>Customer</x-ui.table-th>
                <x-ui.table-th>Status</x-ui.table-th>
                <x-ui.table-th>Total</x-ui.table-th>
                <x-ui.table-th class="text-right">Actions</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($orders as $order)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $order->order_number }}</x-ui.table-td>
                    <x-ui.table-td>{{ $order->user?->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $order->status }}</x-ui.table-td>
                    <x-ui.table-td>${{ number_format($order->total, 2) }}</x-ui.table-td>
                    <x-ui.table-td class="text-right">
                        <div class="flex justify-end gap-2">
                            <button class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50" wire:click="approve({{ $order->id }})">Approve</button>
                            <button class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50" wire:click="cancel({{ $order->id }})">Delete</button>
                        </div>
                    </x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
