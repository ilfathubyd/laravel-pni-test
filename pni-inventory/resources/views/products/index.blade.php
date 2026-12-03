
@extends('layouts.app')

@section('title', 'Data Produk - Inventory Control')
@section('page-title', 'Data Produk')

@section('content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Data Produk
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Kelola dan pantau seluruh produk persediaan gudang.
            </p>
        </div>

        @if(auth()->user()->role?->slug === 'admin')
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                <i data-lucide="plus" class="h-4 w-4"></i>
                Tambah Produk
            </a>
        @endif

    </div>


    {{-- Flash Message --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <i data-lucide="check-circle" class="h-5 w-5"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <i data-lucide="alert-circle" class="h-5 w-5"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- Product Statistics --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Total Produk
                </p>

                <div class="rounded-lg bg-blue-50 p-2 text-blue-600">
                    <i data-lucide="package" class="h-5 w-5"></i>
                </div>
            </div>

            <h3 class="mt-4 text-2xl font-bold text-slate-800">
                {{ $products->total() }}
            </h3>

            <p class="mt-1 text-xs text-slate-400">
                Produk terdaftar
            </p>
        </div>


        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Stok Normal
                </p>

                <div class="rounded-lg bg-green-50 p-2 text-green-600">
                    <i data-lucide="check-circle" class="h-5 w-5"></i>
                </div>
            </div>

            <h3 class="mt-4 text-2xl font-bold text-green-600">
                {{ \App\Models\Product::where('is_active', true)
                    ->whereColumn('current_stock', '>', 'minimum_stock')
                    ->count() }}
            </h3>

            <p class="mt-1 text-xs text-slate-400">
                Stok di atas batas minimum
            </p>
        </div>


        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Stok Menipis
                </p>

                <div class="rounded-lg bg-amber-50 p-2 text-amber-600">
                    <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                </div>
            </div>

            <h3 class="mt-4 text-2xl font-bold text-amber-600">
                {{ \App\Models\Product::where('is_active', true)
                    ->where('current_stock', '>', 0)
                    ->whereColumn('current_stock', '<=', 'minimum_stock')
                    ->count() }}
            </h3>

            <p class="mt-1 text-xs text-slate-400">
                Perlu perhatian
            </p>
        </div>


        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">
                    Stok Habis
                </p>

                <div class="rounded-lg bg-red-50 p-2 text-red-600">
                    <i data-lucide="package-x" class="h-5 w-5"></i>
                </div>
            </div>

            <h3 class="mt-4 text-2xl font-bold text-red-600">
                {{ \App\Models\Product::where('is_active', true)
                    ->where('current_stock', '<=', 0)
                    ->count() }}
            </h3>

            <p class="mt-1 text-xs text-slate-400">
                Produk tanpa persediaan
            </p>
        </div>

    </div>


    {{-- Product Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- Search and Filter --}}
        <div class="border-b border-slate-200 p-5">

            <form action="{{ route('products.index') }}" method="GET"
                  class="flex flex-col gap-3 lg:flex-row">

                <div class="relative flex-1">
                    <i data-lucide="search"
                       class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400">
                    </i>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama atau kode produk..."
                        class="w-full rounded-lg border border-slate-200 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div class="w-full lg:w-64">
                    <select
                        name="category_id"
                        class="w-full rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <option value="">Semua Kategori</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(request('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <button type="submit"
                    class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">

                    Filter
                </button>

                <a href="{{ route('products.index') }}"
                   class="rounded-lg border border-slate-200 px-5 py-2.5 text-center text-sm font-medium text-slate-600 transition hover:bg-slate-50">

                    Reset
                </a>

            </form>

        </div>


        {{-- Table Header --}}
        <div class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="font-semibold text-slate-800">
                    Daftar Produk
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Informasi produk dan kondisi persediaan.
                </p>
            </div>

            <span class="text-xs text-slate-500">
                Menampilkan {{ $products->firstItem() ?? 0 }}
                - {{ $products->lastItem() ?? 0 }}
                dari {{ $products->total() }} produk
            </span>

        </div>


        {{-- Table --}}
        <div class="overflow-x-auto">

            <table class="w-full whitespace-nowrap text-left">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                    <tr>
                        <th class="px-5 py-4 font-semibold">Produk</th>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 font-semibold">Lokasi</th>
                        <th class="px-5 py-4 text-right font-semibold">Stok</th>
                        <th class="px-5 py-4 text-right font-semibold">Minimum</th>
                        <th class="px-5 py-4 text-center font-semibold">Status</th>

                        @if(auth()->user()->role?->slug === 'admin')
                            <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                        @endif
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100 text-sm">

                    @forelse($products as $product)

                        <tr class="transition hover:bg-slate-50">

                            {{-- Product --}}
                            <td class="px-5 py-4">

                                <div>
                                    <p class="font-semibold text-slate-800">
                                        {{ $product->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $product->code }}
                                    </p>
                                </div>

                            </td>


                            {{-- Category --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $product->category?->name ?? '-' }}
                            </td>


                            {{-- Location --}}
                            <td class="px-5 py-4 text-slate-600">
                                {{ $product->location ?? '-' }}
                            </td>


                            {{-- Current Stock --}}
                            <td class="px-5 py-4 text-right">

                                <span class="font-semibold text-slate-800">
                                    {{ number_format((float) $product->current_stock, 3, ',', '.') }}
                                </span>

                                <span class="text-xs text-slate-400">
                                    {{ $product->unit }}
                                </span>

                            </td>


                            {{-- Minimum Stock --}}
                            <td class="px-5 py-4 text-right text-slate-600">

                                {{ number_format((float) $product->minimum_stock, 3, ',', '.') }}

                                <span class="text-xs text-slate-400">
                                    {{ $product->unit }}
                                </span>

                            </td>


                            {{-- Status --}}
                            <td class="px-5 py-4 text-center">

                                @if($product->current_stock <= 0)

                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Habis
                                    </span>

                                @elseif($product->current_stock <= $product->minimum_stock)

                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Menipis
                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                        Normal
                                    </span>

                                @endif

                            </td>


                            {{-- Actions --}}
                            @if(auth()->user()->role?->slug === 'admin')

                                <td class="px-5 py-4">

                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('products.edit', $product) }}"
                                           class="rounded-lg p-2 text-blue-600 transition hover:bg-blue-50"
                                           title="Edit Produk">

                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </a>


                                        <form
                                            action="{{ route('products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="rounded-lg p-2 text-red-600 transition hover:bg-red-50"
                                                title="Hapus Produk">

                                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ auth()->user()->role?->slug === 'admin' ? 7 : 6 }}"
                                class="px-5 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="rounded-full bg-slate-100 p-4">
                                        <i data-lucide="package-search"
                                           class="h-8 w-8 text-slate-400">
                                        </i>
                                    </div>

                                    <h3 class="mt-4 font-semibold text-slate-700">
                                        Produk tidak ditemukan
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Belum ada produk atau pencarian tidak menemukan hasil.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if($products->hasPages())

            <div class="border-t border-slate-200 px-5 py-4">

                {{ $products->withQueryString()->links() }}

            </div>

        @endif

    </div>

</div>

@endsection
