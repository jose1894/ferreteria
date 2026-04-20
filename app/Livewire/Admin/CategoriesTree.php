<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoriesTree extends Component
{
    public $roots;
    public $newRootName = '';
    public $newChild = [];
    public $editingId = null;
    public $editingName = '';
    public $editingParentId = null;
    public $showEditModal = false;
    public $dropdownCategories = [];
    public $showOffcanvas = false;
    public $offcanvasMode = 'createRoot'; // 'createRoot' | 'createChild' | 'edit'
    public $offcanvasParentId = null;
    public $offcanvasName = '';
    public $offcanvasParentName = null;

    // Handlers for Offcanvas
    public function openOffcanvasCreateRoot()
    {
        $this->offcanvasMode = 'createRoot';
        $this->offcanvasName = '';
        $this->offcanvasParentId = null;
        $this->showOffcanvas = true;
    }

    public function openOffcanvasCreateChild(int $parentId)
    {
        $this->offcanvasMode = 'createChild';
        $this->offcanvasParentId = $parentId;
        $this->offcanvasName = '';
        $this->showOffcanvas = true;
    }

    public function openOffcanvasEdit(int $id)
    {
        $node = Category::find($id);
        if ($node) {
            $this->editingId = $id;
            $this->offcanvasMode = 'edit';
            $this->offcanvasName = $node->name;
            $this->offcanvasParentId = $node->parent_id;
            $this->showOffcanvas = true;
        }
    }

    public function closeOffcanvas()
    {
        $this->showOffcanvas = false;
        $this->offcanvasName = '';
        $this->offcanvasParentId = null;
        $this->offcanvasMode = 'createRoot';
    }

    public function saveOffcanvas()
    {
        if ($this->offcanvasMode === 'createRoot') {
            $this->createRoot();
        } elseif ($this->offcanvasMode === 'createChild') {
            if ($this->offcanvasParentId) {
                $this->createChild($this->offcanvasParentId, $this->offcanvasName);
            }
        } else {
            // Edit mode: update the node if we have an id in editingId
            if ($this->editingId) {
                $node = Category::find($this->editingId);
                if ($node) {
                    $node->update(['name' => $this->offcanvasName, 'parent_id' => $this->offcanvasParentId, 'slug' => Str::slug($this->offcanvasName)]);
                }
            }
        }
        $this->closeOffcanvas();
        $this->refreshTree();
    }

    public function mount(): void
    {
        $this->roots = Category::whereNull('parent_id')
            ->with(['childrenRecursive' => function($q){ $q->with('childrenRecursive'); }])
            ->get();
        $this->dropdownCategories = Category::orderBy('name')->pluck('name','id')->toArray();
    }

    public function render()
    {
        return view('livewire.admin.categories-tree', ['roots' => $this->roots, 'showEditModal' => $this->showEditModal, 'dropdownCategories' => $this->dropdownCategories]);
    }

    public function createRoot()
    {
        if (trim($this->newRootName) !== '') {
            Category::create([
                'name' => $this->newRootName,
                'slug' => Str::slug($this->newRootName),
                'parent_id' => null,
                'is_active' => true,
            ]);
            $this->newRootName = '';
            $this->refreshTree();
        }
    }

    public function createChild(int $parentId, string $childName)
    {
        if (trim($childName) !== '') {
            Category::create([
                'name' => $childName,
                'slug' => Str::slug($childName),
                'parent_id' => $parentId,
                'is_active' => true,
            ]);
            $this->refreshTree();
        }
    }

    public function addChildFromNode(int $parentId)
    {
        $name = $this->newChild[$parentId] ?? '';
        if (trim($name) !== '') {
            $this->createChild($parentId, $name);
            $this->newChild[$parentId] = '';
        }
    }

    public function openEdit(int $id, string $name, ?int $parentId = null)
    {
        $this->editingId = $id;
        $this->editingName = $name;
        $this->editingParentId = $parentId;
        $this->showEditModal = true;
    }

    public function saveEdit()
    {
        if ($this->editingId) {
            $node = Category::find($this->editingId);
            if ($node) {
                $node->update(['name' => $this->editingName, 'slug' => Str::slug($this->editingName)]);
            }
        }
        $this->showEditModal = false;
        $this->editingId = null;
        $this->refreshTree();
    }

    public function cancelEdit()
    {
        $this->showEditModal = false;
        $this->editingId = null;
    }

    public function deleteNode(int $id)
    {
        $node = Category::find($id);
        if ($node) {
            if ($node->children()->count() > 0) {
                return;
            }
            $node->delete();
            $this->refreshTree();
        }
    }

    protected function refreshTree()
    {
        $this->roots = Category::whereNull('parent_id')
            ->with(['childrenRecursive' => function($q){ $q->with('childrenRecursive'); }])
            ->get();
    }
}
