
@extends('layouts.app')

@section('title', 'Kategori Produk - Inventory Control')
@section('page-title', 'Kategori Produk')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Kategori Produk
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola kategori untuk mengelompokkan produk inventaris.
            </p>
        </div>

        @if(auth()->user()->role->slug === 'admin')
            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5
                      bg-blue-600 hover:bg-blue-700 text-white text-sm
                      font-semibold rounded-xl transition shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Kategori
            </a>
        @endif
    </div>


    {{-- Alert Success --}}
    @if(session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl
                    bg-green-50 border border-green-200 text-green-700">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <p class="text-sm font-medium">
                {{ session('success') }}
            </p>
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="flex items-center gap-3 p-4 rounded-xl
                    bg-red-50 border border-red-200 text-red-700">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
            <p class="text-sm font-medium">
                {{ session('error') }}
            </p>
        </div>
    @endif


    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Kategori</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $categories->total() }}
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-xl bg-blue-50
                            flex items-center justify-center">
                    <i data-lucide="layers"
                       class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Kategori dengan Produk</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $categories->where('products_count', '>', 0)->count() }}
                    </h3>
                </div>

                <div class="w-12 h-12 rounded-xl bg-green-50
                            flex items-center justify-center">
                    <i data-lucide="package"
                       class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
        </div>

    </div>


    {{-- Tabel Kategori --}}
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        {{-- Search --}}
        <div class="p-5 border-b border-slate-100">
            <form action="{{ route('categories.index') }}"
                  method="GET"
                  class="flex flex-col sm:flex-row gap-3">

                <div class="relative flex-1">
                    <i data-lucide="search"
                       class="w-4 h-4 text-slate-400 absolute left-3 top-1/2
                              -translate-y-1/2"></i>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama kategori..."
                           class="w-full pl-10 pr-4 py-2.5 border border-slate-200
                                  rounded-xl text-sm focus:outline-none
                                  focus:ring-2 focus:ring-blue-500
                                  focus:border-blue-500">
                </div>

                <button type="submit"
                        class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900
                               text-white text-sm font-medium rounded-xl">
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('categories.index') }}"
                       class="px-5 py-2.5 border border-slate-200
                              text-slate-600 text-sm font-medium
                              rounded-xl text-center hover:bg-slate-50">
                        Reset
                    </a>
                @endif

            </form>
        </div>


        {{-- Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-500 uppercase
                              text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No</th>
                        <th class="px-6 py-4 font-semibold">Nama Kategori</th>
                        <th class="px-6 py-4 font-semibold">Deskripsi</th>
                        <th class="px-6 py-4 font-semibold text-center">
                            Jumlah Produk
                        </th>
                        <th class="px-6 py-4 font-semibold text-center">
                            Status
                        </th>

                        @if(auth()->user()->role->slug === 'admin')
                            <th class="px-6 py-4 font-semibold text-center">
                                Aksi
                            </th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($categories as $index => $category)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $categories->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-xl
                                                bg-blue-50 flex items-center
                                                justify-center">
                                        <i data-lucide="tag"
                                           class="w-5 h-5 text-blue-600"></i>
                                    </div>

                                    <span class="font-semibold text-slate-800">
                                        {{ $category->name }}
                                    </span>

                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $category->description ?: '-' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-lg
                                             bg-blue-50 text-blue-700
                                             font-semibold text-xs">
                                    {{ $category->products_count }} Produk
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($category->is_active)
                                    <span class="px-3 py-1 rounded-full
                                                 bg-green-50 text-green-700
                                                 text-xs font-semibold">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full
                                                 bg-slate-100 text-slate-600
                                                 text-xs font-semibold">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            @if(auth()->user()->role->slug === 'admin')
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('categories.edit', $category->id) }}"
                                           class="p-2 rounded-lg text-blue-600
                                                  hover:bg-blue-50"
                                           title="Edit kategori">
                                            <i data-lucide="pencil"
                                               class="w-4 h-4"></i>
                                        </a>

                                        <form action="{{ route('categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="p-2 rounded-lg text-red-600
                                                           hover:bg-red-50"
                                                    title="Hapus kategori">
                                                <i data-lucide="trash-2"
                                                   class="w-4 h-4"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            @endif

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ auth()->user()->role->slug === 'admin' ? 6 : 5 }}"
                                class="px-6 py-16 text-center">

                                <div class="flex flex-col items-center">

                                    <div class="w-16 h-16 rounded-2xl
                                                bg-slate-100 flex items-center
                                                justify-center mb-4">
                                        <i data-lucide="layers"
                                           class="w-8 h-8 text-slate-400"></i>
                                    </div>

                                    <h3 class="text-base font-semibold text-slate-700">
                                        Belum Ada Kategori
                                    </h3>

                                    <p class="text-sm text-slate-400 mt-1">
                                        Kategori produk belum tersedia.
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $categories->links() }}
        </div>

    </div>

</div>

@endsection
