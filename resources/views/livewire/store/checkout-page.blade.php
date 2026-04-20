<div class="mx-auto max-w-2xl px-6 py-10">
    <h1 class="text-2xl font-semibold">Checkout</h1>
    <form wire:submit.prevent="submit" class="mt-6 space-y-4">
        <select wire:model.live="branchId" class="w-full rounded border px-4 py-2">
            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
            @endforeach
        </select>
        <input wire:model="customer_name" placeholder="Customer name" class="w-full rounded border px-4 py-2" />
        <input wire:model="customer_phone" placeholder="Customer phone" class="w-full rounded border px-4 py-2" />
        <input wire:model="customer_email" placeholder="Customer email" class="w-full rounded border px-4 py-2" />
        <select wire:model="dispatch_type" class="w-full rounded border px-4 py-2">
            <option value="transporte_propio">Transporte propio</option>
            <option value="retiro_sucursal">Retiro en sucursal</option>
            <option value="transporte_cliente">Transporte cliente</option>
        </select>
        <textarea wire:model="notes" placeholder="Notes" class="w-full rounded border px-4 py-2"></textarea>
        <button class="rounded bg-black px-4 py-2 text-white">Create order</button>
    </form>
</div>
