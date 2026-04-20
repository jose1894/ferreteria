<div class="space-y-6">
    <x-ui.page-header title="Users" description="Manage staff access and branch assignments." action-label="Add User" action-href="#" />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Name</x-ui.table-th>
                <x-ui.table-th>Email</x-ui.table-th>
                <x-ui.table-th>Phone</x-ui.table-th>
                <x-ui.table-th>Roles</x-ui.table-th>
                <x-ui.table-th>Branches</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($users as $user)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $user->name }}</x-ui.table-td>
                    <x-ui.table-td>{{ $user->email }}</x-ui.table-td>
                    <x-ui.table-td>{{ $user->phone }}</x-ui.table-td>
                    <x-ui.table-td>{{ $user->getRoleNames()->join(', ') }}</x-ui.table-td>
                    <x-ui.table-td>{{ $user->branches->pluck('name')->join(', ') }}</x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
