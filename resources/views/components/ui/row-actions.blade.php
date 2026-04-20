@props(['viewHref' => null, 'editHref' => null, 'deleteAction' => null])

<div class="flex items-center gap-2">
    @if($viewHref)
        <a href="{{ $viewHref }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50" wire:navigate>View</a>
    @endif
    @if($editHref)
        <a href="{{ $editHref }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50" wire:navigate>Edit</a>
    @endif
    @if($deleteAction)
        <button type="button" wire:click="{{ $deleteAction }}" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
    @endif
</div>
