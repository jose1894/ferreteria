<div class="mx-auto max-w-7xl px-6 py-10">
    <form class="mb-8 grid gap-3 md:grid-cols-3" wire:submit.prevent>
        <input type="text" wire:model.live="search" placeholder="Search by name, SKU or category" class="rounded border px-4 py-2" />
        <select wire:model.live="branchId" class="rounded border px-4 py-2">
            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
            @endforeach
        </select>
        <select wire:model.live="categoryId" class="rounded border px-4 py-2">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </form>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($products as $product)
            <a href="{{ route('store.products.show', $product) }}" class="rounded-lg border bg-white p-4 shadow-sm">
                <h3 class="font-semibold">{{ $product->name }}</h3>
                <p class="text-sm text-slate-500">{{ $product->category?->name }}</p>
                <p class="mt-2 text-sm">{{ $product->variants->first()?->sku }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-8">{{ $products->links() }}</div>
</div>
