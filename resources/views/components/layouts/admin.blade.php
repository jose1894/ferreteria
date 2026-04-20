<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin | {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans bg-slate-50 text-slate-900 antialiased">
    <x-layouts.dashboard-shell>
        <x-slot name="sidebar">
            <x-layouts.dashboard-sidebar />
        </x-slot>

        <x-slot name="header">
            <x-layouts.dashboard-header />
        </x-slot>

        {{ $slot }}

        <x-slot name="footer">
            <x-layouts.dashboard-footer />
        </x-slot>
    </x-layouts.dashboard-shell>
    @livewireScripts
</body>
</html>
