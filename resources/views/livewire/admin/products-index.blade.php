<div class="space-y-6">
    <x-ui.page-header title="Products" description="Catalog management list." action-label="Add Product" action-href="#" />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Name</x-ui.table-th>
                <x-ui.table-th>Category</x-ui.table-th>
                <x-ui.table-th>Price Source</x-ui.table-th>
                <x-ui.table-th>Status</x-ui.table-th>
                <x-ui.table-th class="text-right">Actions</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($products as $product)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $product->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $product->category?->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $product->price_source }}</x-ui.table-td>
                    <x-ui.table-td>{{ $product->is_active ? 'Active' : 'Inactive' }}</x-ui.table-td>
                    <x-ui.table-td class="text-right"><x-ui.row-actions /></x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
