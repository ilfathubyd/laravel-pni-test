
<aside class="hidden md:flex md:w-64 md:flex-col bg-slate-900 text-white min-h-screen shrink-0">

    {{-- Brand --}}
    <div class="px-6 py-6 border-b border-slate-800">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600">
                <i data-lucide="boxes" class="h-6 w-6"></i>
            </div>

            <div>
                <h1 class="text-lg font-bold tracking-wide">
                    INVENTORY
                </h1>
                <p class="text-xs text-slate-400">
                    Control System
                </p>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-7 overflow-y-auto px-4 py-6">

        <div>
            <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Main Menu
            </p>

            <div class="space-y-1">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                   {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
                    Dashboard
                </a>

                <a href="{{ route('products.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                   {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="package" class="h-5 w-5"></i>
                    Produk
                </a>

                <a href="{{ route('categories.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                   {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layers" class="h-5 w-5"></i>
                    Kategori
                </a>

                <a href="{{ route('suppliers.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                   {{ request()->routeIs('suppliers.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="truck" class="h-5 w-5"></i>
                    Supplier
                </a>

            </div>
        </div>

        <div>
            <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                Inventory
            </p>

            <div class="space-y-1">

                <a href="{{ route('stock-in.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                   {{ request()->routeIs('stock-in.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="package-plus" class="h-5 w-5"></i>
                    Barang Masuk
                </a>

                <a href="{{ route('stock-out.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                   {{ request()->routeIs('stock-out.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="package-minus" class="h-5 w-5"></i>
                    Barang Keluar
                </a>

                @if(auth()->user()->role?->slug === 'spv')
                    <a href="{{ route('approvals.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition
                       {{ request()->routeIs('approvals.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <i data-lucide="clipboard-check" class="h-5 w-5"></i>
                        Persetujuan
                    </a>
                @endif

            </div>
        </div>

    </nav>

    {{-- Footer --}}
    <div class="border-t border-slate-800 px-6 py-4">
        <p class="text-xs text-slate-500">
            Inventory Control v1.0
        </p>
    </div>

</aside>
