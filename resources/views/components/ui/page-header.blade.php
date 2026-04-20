@props(['title', 'description' => null, 'actionLabel' => null, 'actionHref' => null])

<div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">{{ $title }}</h1>
        @if($description)
            <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
        @endif
    </div>
    @if($actionLabel && $actionHref)
        <a href="{{ $actionHref }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500" wire:navigate>
            {{ $actionLabel }}
        </a>
    @endif
</div>
