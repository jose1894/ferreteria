<div class="p-4">
    <div class="border rounded-lg p-4">
        <div class="flex items-center justify-between mb-4">
            <div class="text-xl font-semibold">Category Tree</div>
            <div class="flex items-center gap-2" style="min-width:420px;">
                <input class="border rounded px-2 py-1" placeholder="New root name" wire:model="newRootName" />
                <button class="bg-green-600 text-white px-3 py-1 rounded" wire:click="openOffcanvasCreateRoot">Add Root</button>
            </div>
        </div>
    <ul class="ml-0 pl-0 list-none">
      @foreach ($roots as $root)
        @include('livewire.admin.categories-tree-node', ['node' => $root, 'depth' => 0])
      @endforeach
    </ul>
    </div>
</div>

@if ($showEditModal)
  <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" aria-label="Edit Category Dialog">
    <div class="bg-white rounded-lg shadow-lg w-1/3 p-4" role="dialog">
      <h3 class="text-lg font-semibold mb-2">Edit Category</h3>
      <div class="space-y-3">
        <input type="text" class="w-full border rounded px-3 py-2" wire:model="editingName" placeholder="Category name" />
        <select class="w-full border rounded px-3 py-2" wire:model="editingParentId">
          <option value="">Root</option>
          @foreach ($dropdownCategories as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
          @endforeach
        </select>
      </div>
      <div class="mt-3 flex justify-end gap-2">
        <button class="px-3 py-2 rounded bg-gray-200" wire:click="cancelEdit">Cancel</button>
        <button class="px-3 py-2 rounded bg-green-600 text-white" wire:click="saveEdit">Save</button>
      </div>
    </div>
  </div>
@endif

  <!-- Offcanvas Right for CRUD (Create Root / Create Child / Edit) -->
@if ($showOffcanvas)
  <div class="fixed inset-0 z-40 bg-black bg-opacity-40" aria-label="Offcanvas Overlay"></div>
  <aside class="fixed top-0 right-0 h-full w-72 bg-white shadow-xl p-4" aria-label="Offcanvas Editor">
    <h3 class="text-lg font-semibold mb-3">{{ $offcanvasMode === 'createRoot' ? 'Add Root Category' : ($offcanvasMode === 'createChild' ? 'Add Child Category' : 'Edit Category') }}</h3>
    <label class="block text-sm mb-1">Name</label>
    <input class="w-full border rounded px-3 py-2 mb-3" wire:model="offcanvasName" placeholder="Category name" />
    <label class="block text-sm mb-1">Parent</label>
    <select class="w-full border rounded px-3 py-2 mb-3" wire:model="offcanvasParentId">
      <option value="">Root</option>
      @foreach ($dropdownCategories as $id => $name)
        <option value="{{ $id }}">{{ $name }}</option>
      @endforeach
    </select>
    <div class="mt-4 flex justify-end gap-2">
      <button class="px-3 py-2 rounded bg-gray-200" wire:click="closeOffcanvas">Cancel</button>
      <button class="px-3 py-2 rounded bg-green-600 text-white" wire:click="saveOffcanvas">Save</button>
    </div>
  </aside>
@endif
