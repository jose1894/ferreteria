<div class="space-y-6">
    <x-ui.page-header title="Banners" description="Homepage and campaign banner management." action-label="Add Banner" action-href="#" />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Title</x-ui.table-th>
                <x-ui.table-th>Link</x-ui.table-th>
                <x-ui.table-th>Status</x-ui.table-th>
                <x-ui.table-th>Schedule</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($banners as $banner)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $banner->title }}</x-ui.table-td>
                    <x-ui.table-td>{{ $banner->link_url }}</x-ui.table-td>
                    <x-ui.table-td>{{ $banner->is_active ? 'Active' : 'Inactive' }}</x-ui.table-td>
                    <x-ui.table-td>{{ $banner->starts_at?->format('Y-m-d') }} - {{ $banner->ends_at?->format('Y-m-d') }}</x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
