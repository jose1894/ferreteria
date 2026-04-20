@props(['label', 'name' => null, 'error' => null])

<div class="space-y-1.5">
    <label class="block text-sm font-medium text-slate-700">{{ $label }}</label>
    {{ $slot }}
    @if($error)
        <p class="text-sm text-rose-600">{{ $error }}</p>
    @endif
</div>
