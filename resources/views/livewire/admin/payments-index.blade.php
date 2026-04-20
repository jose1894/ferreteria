<div class="space-y-6">
    <x-ui.page-header title="Payments" description="Manual review and validation queue." />

    <x-ui.table>
        <x-ui.table-header>
            <x-ui.table-row>
                <x-ui.table-th>Order</x-ui.table-th>
                <x-ui.table-th>Method</x-ui.table-th>
                <x-ui.table-th>Status</x-ui.table-th>
                <x-ui.table-th>Amount</x-ui.table-th>
                <x-ui.table-th class="text-right">Actions</x-ui.table-th>
            </x-ui.table-row>
        </x-ui.table-header>
        <x-ui.table-body>
            @foreach ($payments as $payment)
                <x-ui.table-row>
                    <x-ui.table-td>{{ $payment->order?->order_number }}</x-ui.table-td>
                    <x-ui.table-td>{{ $payment->method }}</x-ui.table-td>
                    <x-ui.table-td>{{ $payment->status }}</x-ui.table-td>
                    <x-ui.table-td>${{ number_format($payment->amount, 2) }}</x-ui.table-td>
                    <x-ui.table-td class="text-right">
                        <div class="flex justify-end gap-2">
                            <button class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50" wire:click="verify({{ $payment->id }})">Verify</button>
                            <button class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50" wire:click="cancel({{ $payment->id }})">Delete</button>
                        </div>
                    </x-ui.table-td>
                </x-ui.table-row>
            @endforeach
        </x-ui.table-body>
    </x-ui.table>
</div>
