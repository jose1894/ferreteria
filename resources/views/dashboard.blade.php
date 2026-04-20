<x-app-layout>
    <div class="grid gap-6 lg:grid-cols-3">
        <x-ui.card class="lg:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-emerald-600">Overview</p>
                    <h1 class="mt-1 text-2xl font-semibold text-slate-900">Welcome back, {{ auth()->user()->name }}</h1>
                    <p class="mt-2 text-sm text-slate-500">Use the sidebar to navigate admin and seller workflows.</p>
                </div>
                <a href="{{ route('store.home') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">View store</a>
            </div>
        </x-ui.card>

        <x-ui.card>
            <p class="text-sm font-medium text-slate-500">Quick Stats</p>
            <div class="mt-4 space-y-3 text-sm text-slate-600">
                <div class="flex justify-between"><span>Role</span><span class="font-medium text-slate-900">{{ auth()->user()->getRoleNames()->first() }}</span></div>
                <div class="flex justify-between"><span>Assigned branches</span><span class="font-medium text-slate-900">{{ auth()->user()->branches()->count() }}</span></div>
            </div>
        </x-ui.card>
    </div>

    <x-ui.card>
        <div class="grid gap-4 md:grid-cols-3">
            <a class="rounded-xl border border-slate-200 bg-slate-50 p-4 hover:bg-white" href="{{ route('store.home') }}">Store</a>
            <a class="rounded-xl border border-slate-200 bg-slate-50 p-4 hover:bg-white" href="{{ route('admin.orders.index') }}">Orders</a>
            <a class="rounded-xl border border-slate-200 bg-slate-50 p-4 hover:bg-white" href="{{ route('seller.orders.index') }}">Seller orders</a>
        </div>
    </x-ui.card>
</x-app-layout>
