<?php

namespace App\Livewire\Store;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class CatalogIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $branchId = null;
    public ?int $categoryId = null;

    public function mount(): void
    {
        $this->branchId = Branch::query()->where('code', 'HQ')->value('id');
    }

    public function render()
    {
        $branches = Branch::query()->where('is_active', true)->orderBy('name')->get();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

        $products = Product::query()
            ->with(['category', 'variants', 'images'])
            ->where('is_active', true)
            ->when($this->categoryId, fn ($query) => $query->where('category_id', $this->categoryId))
            ->when($this->search, function ($query) {
                $search = '%' . $this->search . '%';
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', $search)
                        ->orWhereHas('variants', fn ($variantQuery) => $variantQuery->where('sku', 'like', $search))
                        ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', $search));
                });
            })
            ->latest()
            ->paginate(12);

        return view('livewire.store.catalog-index', [
            'branches' => $branches,
            'categories' => $categories,
            'products' => $products,
        ])->layout('components.layouts.store');
    }
}
