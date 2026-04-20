<div class="space-y-6">
    <x-ui.page-header title="Reports" description="Operational snapshot across the store." action-label="Export" action-href="#" />

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($metrics as $label => $value)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm font-medium text-slate-500">{{ ucfirst($label) }}</div>
                <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $value }}</div>
            </div>
        @endforeach
    </div>
</div>
