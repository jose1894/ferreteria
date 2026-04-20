<div class="space-y-6">
    <x-ui.page-header title="Inventory" description="Branch stock and reorder control." action-label="Adjust Stock" action-href="#" />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Branch</x-ui.table-th>
                <x-ui.table-th>Product</x-ui.table-th>
                <x-ui.table-th>SKU</x-ui.table-th>
                <x-ui.table-th>On Hand</x-ui.table-th>
                <x-ui.table-th>Reserved</x-ui.table-th>
                <x-ui.table-th>Reorder</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($stocks as $stock)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $stock->branch?->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $stock->variant?->product?->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $stock->variant?->sku }}</x-ui.table-td>
                    <x-ui.table-td>{{ $stock->stock_on_hand }}</x-ui.table-td>
                    <x-ui.table-td>{{ $stock->reserved_stock }}</x-ui.table-td>
                    <x-ui.table-td>{{ $stock->reorder_point }}</x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
