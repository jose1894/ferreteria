<div class="space-y-6">
    <x-ui.page-header title="Promotions" description="Discount codes and campaign offers." action-label="Add Promotion" action-href="#" />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Name</x-ui.table-th>
                <x-ui.table-th>Code</x-ui.table-th>
                <x-ui.table-th>Type</x-ui.table-th>
                <x-ui.table-th>Value</x-ui.table-th>
                <x-ui.table-th>Items</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($promotions as $promotion)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $promotion->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $promotion->code }}</x-ui.table-td>
                    <x-ui.table-td>{{ $promotion->type }}</x-ui.table-td>
                    <x-ui.table-td>{{ $promotion->value }}</x-ui.table-td>
                    <x-ui.table-td>{{ $promotion->items_count }}</x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
