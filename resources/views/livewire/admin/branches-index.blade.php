<div class="space-y-6">
    <x-ui.page-header title="Branches" description="Manage branches and warehouse locations." action-label="Add Branch" action-href="#" />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Name</x-ui.table-th>
                <x-ui.table-th>Code</x-ui.table-th>
                <x-ui.table-th>Status</x-ui.table-th>
                <x-ui.table-th class="text-right">Actions</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($branches as $branch)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $branch->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $branch->code }}</x-ui.table-td>
                    <x-ui.table-td>{{ $branch->is_active ? 'Active' : 'Inactive' }}</x-ui.table-td>
                    <x-ui.table-td class="text-right"><x-ui.row-actions /></x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
