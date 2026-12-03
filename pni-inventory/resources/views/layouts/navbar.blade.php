
<header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white px-6">

    {{-- Page Information --}}
    <div>
        <h2 class="text-lg font-semibold text-slate-800">
            @yield('page-title', 'Dashboard')
        </h2>

        <p class="mt-1 text-xs text-slate-500">
            Inventory Management System
        </p>
    </div>

    {{-- User Profile --}}
    <div class="flex items-center gap-4">

        <div class="hidden text-right sm:block">
            <p class="text-sm font-semibold text-slate-800">
                {{ auth()->user()->name }}
            </p>

            <p class="text-xs text-slate-500">
                {{ auth()->user()->role?->name ?? 'User' }}
            </p>
        </div>

        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">

                <i data-lucide="log-out" class="h-4 w-4"></i>

                <span class="hidden sm:inline">Logout</span>
            </button>
        </form>

    </div>

</header>
