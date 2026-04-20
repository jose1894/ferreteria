<div class="space-y-6">
    <x-ui.page-header title="Price Authorizations" description="Review pending and approved price changes." action-label="Review Queue" action-href="#" />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Branch</x-ui.table-th>
                <x-ui.table-th>Product</x-ui.table-th>
                <x-ui.table-th>Previous</x-ui.table-th>
                <x-ui.table-th>New</x-ui.table-th>
                <x-ui.table-th>Status</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($changes as $change)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $change->branch?->name ?? $change->branch_id }}</x-ui.table-td>
                    <x-ui.table-td>{{ $change->variant?->product?->name ?? $change->product_id ?? $change->product_variant_id }}</x-ui.table-td>
                    <x-ui.table-td>{{ $change->previous_price }}</x-ui.table-td>
                    <x-ui.table-td>{{ $change->new_price }}</x-ui.table-td>
                    <x-ui.table-td>{{ $change->status }}{{ $change->authorizer?->name ? ' · '.$change->authorizer->name : '' }}</x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
