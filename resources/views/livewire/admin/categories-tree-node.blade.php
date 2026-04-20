<li x-data="{ open: true }" class="mb-1" style="margin-left: {{ ($depth ?? 0) * 14 }}px;">
  <div class="flex items-center gap-2">
    @if ($node->childrenRecursive->isNotEmpty())
    <button @click="open = !open" class="text-xs rounded border px-1 py-0.5 mr-1">{{ $open ? '-' : '+' }}</button>
    @endif
    <span class="font-semibold">{{ $node->name }}</span>
    <button wire:click="openEdit({{ $node->id }}, '{{ addslashes($node->name) }}')" class="ml-2 text-xs text-blue-600 hover:underline">Edit</button>
    <span class="ml-2 text-xs text-gray-500">{{ $node->childrenRecursive->count() }} hijos</span>
    <span class="ml-2">
      <button class="text-xs bg-green-600 text-white px-2 py-1 rounded" wire:click="openOffcanvasCreateChild({{ $node->id }})">Add Child</button>
    </span>
  </div>
  @if ($node->childrenRecursive->isNotEmpty())
    <ul class="ml-6 mt-2 list-disc" x-show="open" style="display: block;">
      @foreach ($node->childrenRecursive as $child)
        @include('livewire.admin.categories-tree-node', ['node' => $child, 'depth' => ($depth ?? 0) + 1])
      @endforeach
    </ul>
  @endif
</li>
