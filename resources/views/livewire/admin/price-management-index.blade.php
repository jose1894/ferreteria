<div class="space-y-6">
    <x-ui.page-header title="Price Management" description="Branch-level prices and effective dates." action-label="New Price" action-href="#" />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Branch</x-ui.table-th>
                <x-ui.table-th>Product</x-ui.table-th>
                <x-ui.table-th>SKU</x-ui.table-th>
                <x-ui.table-th>Price</x-ui.table-th>
                <x-ui.table-th>Status</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($prices as $price)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $price->branch?->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $price->variant?->product?->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $price->variant?->sku }}</x-ui.table-td>
                    <x-ui.table-td>{{ $price->price }}</x-ui.table-td>
                    <x-ui.table-td>{{ $price->is_active ? 'Active' : 'Inactive' }}</x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
