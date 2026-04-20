@props(['items' => []])

@php
    $role = auth()->user()?->hasRole('admin') ? 'admin' : (auth()->user()?->hasRole('seller') ? 'seller' : 'public');

    $sharedItems = [
        [
            'group' => 'General',
            'label' => 'Dashboard',
            'href' => route('dashboard'),
            'active' => 'dashboard',
            'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 3h6v6H3V3zm8 0h6v10h-6V3zM3 11h6v6H3v-6zm8 12h6v6h-6v-6z"/></svg>',
        ],
        [
            'group' => 'General',
            'label' => 'Profile',
            'href' => route('profile'),
            'active' => 'profile',
            'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 10a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-4.4 0-8 2.2-8 5v1h16v-1c0-2.8-3.6-5-8-5z"/></svg>',
        ],
        [
            'group' => 'General',
            'label' => 'Store Home',
            'href' => route('store.home'),
            'active' => 'store.home',
            'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2 2 7v11h16V7l-8-5zm0 2.3L15.5 7H4.5L10 4.3z"/></svg>',
        ],
    ];

    $sellerItems = [
        ['group' => 'Seller', 'label' => 'Cart', 'href' => route('seller.cart'), 'active' => 'seller.cart', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 4h2l1 2h9l-1 6H7L6 8H4L3 4zm5 12a2 2 0 1 0 0 .01V16zm7 0a2 2 0 1 0 0 .01V16z"/></svg>'],
        ['group' => 'Seller', 'label' => 'Checkout', 'href' => route('seller.checkout'), 'active' => 'seller.checkout', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 5h14v10H3V5zm2 2v6h10V7H5zm2 2h6v2H7V9z"/></svg>'],
        ['group' => 'Seller', 'label' => 'My Orders', 'href' => route('seller.orders.index'), 'active' => 'seller.orders.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M4 3h12v14H4V3zm2 2v2h8V5H6zm0 4v2h8V9H6zm0 4v2h5v-2H6z"/></svg>'],
    ];

    $adminItems = [
        ['group' => 'Management', 'label' => 'Categories', 'href' => route('admin.categories.index'), 'active' => 'admin.categories.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 4h5l2 2h7v10H3V4zm2 2v6h10V8H9L7 6H5z"/></svg>'],
        ['group' => 'Management', 'label' => 'Products', 'href' => route('admin.products.index'), 'active' => 'admin.products.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M4 4h12v12H4V4zm2 2v8h8V6H6z"/></svg>'],
        ['group' => 'Management', 'label' => 'Branches', 'href' => route('admin.branches.index'), 'active' => 'admin.branches.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2 2 8v10h16V8l-8-6zm0 2.5L14.5 8H5.5L10 4.5z"/></svg>'],
        ['group' => 'Commerce', 'label' => 'Inventory', 'href' => route('admin.inventory.index'), 'active' => 'admin.inventory.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M4 4h12v12H4V4zm2 2v8h8V6H6z"/></svg>'],
        ['group' => 'Commerce', 'label' => 'Banners', 'href' => route('admin.banners.index'), 'active' => 'admin.banners.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 5h14v10H3V5zm2 2v6h10V7H5zm2 2h6v2H7V9z"/></svg>'],
        ['group' => 'Commerce', 'label' => 'Users', 'href' => route('admin.users.index'), 'active' => 'admin.users.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 10a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-4.4 0-8 2.2-8 5v1h16v-1c0-2.8-3.6-5-8-5z"/></svg>'],
        ['group' => 'Commerce', 'label' => 'Orders', 'href' => route('admin.orders.index'), 'active' => 'admin.orders.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M4 3h12v14H4V3zm2 2v2h8V5H6zm0 4v2h8V9H6zm0 4v2h5v-2H6z"/></svg>'],
        ['group' => 'Commerce', 'label' => 'Payments', 'href' => route('admin.payments.index'), 'active' => 'admin.payments.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 5h14v10H3V5zm2 2v6h10V7H5zm2 2h6v2H7V9z"/></svg>'],
        ['group' => 'Commerce', 'label' => 'Dispatches', 'href' => route('admin.dispatches.index'), 'active' => 'admin.dispatches.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 5h10v10H3V5zm12 2h2l2 3v5h-4V7zm-1 7a2 2 0 1 0 0 .01V14z"/></svg>'],
        ['group' => 'Commerce', 'label' => 'Promotions', 'href' => route('admin.promotions.index'), 'active' => 'admin.promotions.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2l2.39 4.84L18 8.08l-4 3.9.94 5.52L10 15.82 5.06 17.5 6 11.98 2 8.08l5.61-.24L10 2z"/></svg>'],
        ['group' => 'Commerce', 'label' => 'Price Management', 'href' => route('admin.price-management.index'), 'active' => 'admin.price-management.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M5 4h10v2H5V4zm0 5h10v2H5V9zm0 5h7v2H5v-2z"/></svg>'],
        ['group' => 'Commerce', 'label' => 'Price Authorizations', 'href' => route('admin.price-authorizations.index'), 'active' => 'admin.price-authorizations.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1l3 6 6 .9-4.3 4.2 1 6L10 15.8 4.3 18l1-6L1 7.9 7 7l3-6z"/></svg>'],
        ['group' => 'Reports', 'label' => 'Reports', 'href' => route('admin.reports.index'), 'active' => 'admin.reports.*', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M4 3h2v14H4V3zm5 5h2v9H9V8zm5-3h2v12h-2V5z"/></svg>'],
        ['group' => 'Reports', 'label' => 'Settings', 'href' => route('admin.settings'), 'active' => 'admin.settings', 'icon' => '<svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M11.3 1.8l.7 2.1a6.9 6.9 0 0 1 1.8.8l2-1 1.4 2.4-1.8 1.5c.1.3.1.7.1 1s0 .7-.1 1l1.8 1.5-1.4 2.4-2-1a6.9 6.9 0 0 1-1.8.8l-.7 2.1H8.7l-.7-2.1a6.9 6.9 0 0 1-1.8-.8l-2 1-1.4-2.4 1.8-1.5c-.1-.3-.1-.7-.1-1s0-.7.1-1L2.8 5.3l1.4-2.4 2 1a6.9 6.9 0 0 1 1.8-.8l.7-2.1h3.6zM10 7.5A2.5 2.5 0 1 0 10 12a2.5 2.5 0 0 0 0-4.5z"/></svg>'],
    ];

    $defaultItems = match ($role) {
        'admin' => array_merge($sharedItems, $adminItems),
        'seller' => array_merge($sharedItems, $sellerItems),
        default => $sharedItems,
    };

    $sections = collect($items ?: $defaultItems)->groupBy('group');
@endphp

<nav class="space-y-6">
    @foreach ($sections as $group => $groupItems)
        <div>
            <div class="mb-3 px-3 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $group }}</div>
            <div class="space-y-1">
                @foreach ($groupItems as $item)
                    <a href="{{ $item['href'] }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs($item['active']) ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}" @if(($item['wireNavigate'] ?? true)) wire:navigate @endif>
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-current">{!! $item['icon'] !!}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach
</nav>
