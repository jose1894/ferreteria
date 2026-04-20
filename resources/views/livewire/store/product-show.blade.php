<div class="mx-auto max-w-5xl px-6 py-10">
    <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
    <p class="mt-2 text-slate-600">{{ $product->description }}</p>

    <div class="mt-6 grid gap-6 md:grid-cols-2">
        <div>
            <label class="block text-sm font-medium">Variant</label>
            <select wire:model.live="variantId" class="mt-1 w-full rounded border px-4 py-2">
                @foreach ($product->variants as $variant)
                    <option value="{{ $variant->id }}">{{ $variant->name }} - {{ $variant->sku }}</option>
                @endforeach
            </select>

            <label class="mt-4 block text-sm font-medium">Specification</label>
            <input wire:model="specification" class="mt-1 w-full rounded border px-4 py-2" />

            <label class="mt-4 block text-sm font-medium">Quantity</label>
            <input type="number" min="1" wire:model="quantity" class="mt-1 w-full rounded border px-4 py-2" />

            <div class="mt-4 text-sm text-slate-600">Available: {{ $available }}</div>
            <div class="mt-2 text-lg font-semibold">Price: ${{ number_format($pricing['price'] ?? 0, 2) }}</div>

            @auth
                @if(auth()->user()->hasRole('seller'))
                    <button wire:click="addToCart" class="mt-4 rounded bg-black px-4 py-2 text-white">Add to cart</button>
                @endif
            @endauth
        </div>
    </div>
</div>
