@props(['sidebarItems' => []])

<x-layouts.dashboard-shell>
    <x-slot name="sidebar">
        <x-layouts.dashboard-sidebar :items="$sidebarItems" />
    </x-slot>

    <x-slot name="header">
        <x-layouts.dashboard-header />
    </x-slot>

    {{ $slot }}

    <x-slot name="footer">
        <x-layouts.dashboard-footer />
    </x-slot>
</x-layouts.dashboard-shell>
