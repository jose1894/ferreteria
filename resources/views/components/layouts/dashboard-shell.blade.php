@props(['sidebar' => null, 'header' => null, 'footer' => null])

<div x-data="{ sidebarOpen: false }" class="min-h-screen bg-slate-50 text-slate-900">
    <div class="flex min-h-screen">
        <div class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"></div>

        <aside class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full border-r border-slate-200 bg-slate-950 text-slate-100 transition-transform duration-300 lg:translate-x-0 lg:static lg:z-auto" :class="sidebarOpen ? 'translate-x-0' : ''">
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-300 ring-1 ring-emerald-400/20">
                        <x-application-logo class="h-6 w-6" />
                    </div>
                    <div>
                        <div class="text-sm font-semibold tracking-wide">{{ config('app.name') }}</div>
                        <div class="text-xs text-slate-400">Commerce dashboard</div>
                    </div>
                </a>
                <button class="lg:hidden rounded-lg p-2 text-slate-300 hover:bg-white/10" @click="sidebarOpen = false">✕</button>
            </div>

            <div class="h-[calc(100vh-4rem)] overflow-y-auto px-4 py-5">
                {{ $sidebar ?? '' }}
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col lg:pl-0">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
                <div class="flex h-16 items-center gap-4 px-4 sm:px-6 lg:px-8">
                    <button class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white p-2 text-slate-600 shadow-sm hover:bg-slate-50 lg:hidden" @click="sidebarOpen = true" aria-label="Open sidebar">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2 4h16v2H2V4zm0 5h16v2H2V9zm0 5h16v2H2v-2z"/></svg>
                    </button>

                    <div class="mx-auto flex w-full max-w-3xl items-center gap-3">
                        {{ $header ?? '' }}
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="rounded-xl border border-slate-200 bg-white p-2 text-slate-500 shadow-sm hover:bg-slate-50" aria-label="Notifications">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a5 5 0 0 0-5 5v2.5L3 12v1h14v-1l-2-2.5V7a5 5 0 0 0-5-5zm0 16a2 2 0 0 0 1.9-1.4H8.1A2 2 0 0 0 10 18z"/></svg>
                        </button>

                        <x-dropdown align="right" width="64" contentClasses="py-2 bg-white">
                            <x-slot name="trigger">
                                <button class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2 shadow-sm hover:bg-slate-50">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500 text-sm font-semibold text-white">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                                    <span class="hidden text-left sm:block">
                                        <span class="block text-sm font-medium text-slate-900">{{ auth()->user()->name ?? 'User' }}</span>
                                        <span class="block text-xs text-slate-500">{{ auth()->user()->email ?? '' }}</span>
                                    </span>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile')" wire:navigate>Profile</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left">
                                        <x-dropdown-link>Log Out</x-dropdown-link>
                                    </button>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto w-full max-w-7xl space-y-6">
                    {{ $slot }}
                </div>
            </main>

            <footer class="border-t border-slate-200 bg-white px-4 py-4 sm:px-6 lg:px-8">
                {{ $footer ?? '' }}
            </footer>
        </div>
    </div>
</div>
