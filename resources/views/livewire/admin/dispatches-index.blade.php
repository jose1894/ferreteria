<div class="space-y-6">
    <x-ui.page-header title="Dispatches" description="Track fulfillment and shipment states." />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Order</x-ui.table-th>
                <x-ui.table-th>Type</x-ui.table-th>
                <x-ui.table-th>Status</x-ui.table-th>
                <x-ui.table-th>Tracking</x-ui.table-th>
                <x-ui.table-th class="text-right">Actions</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($orders as $order)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $order->order_number }}</x-ui.table-td>
                    <x-ui.table-td>{{ $order->dispatch?->type }}</x-ui.table-td>
                    <x-ui.table-td>{{ $order->dispatch?->status ?? 'pending' }}</x-ui.table-td>
                    <x-ui.table-td>{{ $order->dispatch?->tracking_number ?? '-' }}</x-ui.table-td>
                    <x-ui.table-td class="text-right"><x-ui.row-actions /></x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
