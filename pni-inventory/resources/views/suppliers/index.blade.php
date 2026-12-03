
@extends('layouts.app')

@section('title', 'Supplier - Inventory Control')
@section('page-title', 'Data Supplier')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Data Supplier
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola data pemasok barang untuk kebutuhan inventaris.
            </p>
        </div>

        @if(auth()->user()->role->slug === 'admin')
            <a href="{{ route('suppliers.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5
                      bg-blue-600 hover:bg-blue-700 text-white text-sm
                      font-semibold rounded-xl transition shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Supplier
            </a>
        @endif
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl bg-green-50
                    border border-green-200 text-green-700">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-3 p-4 rounded-xl bg-red-50
                    border border-red-200 text-red-700">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
            <p class="text-sm font-medium">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Supplier</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $suppliers->total() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50
                            flex items-center justify-center">
                    <i data-lucide="truck" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Supplier dengan Transaksi</p>
                    <h3 class="text-2xl font-bold text-slate-800 mt-2">
                        {{ $suppliers->getCollection()->where('transactions_count', '>', 0)->count() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-green-50
                            flex items-center justify-center">
                    <i data-lucide="package-check"
                       class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Supplier --}}
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        {{-- Pencarian --}}
        <div class="p-5 border-b border-slate-100">
            <form action="{{ route('suppliers.index') }}"
                  method="GET"
                  class="flex flex-col sm:flex-row gap-3">

                <div class="relative flex-1">
                    <i data-lucide="search"
                       class="w-4 h-4 text-slate-400 absolute left-3 top-1/2
                              -translate-y-1/2"></i>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, kontak, telepon, atau email..."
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
                    <a href="{{ route('suppliers.index') }}"
                       class="px-5 py-2.5 border border-slate-200
                              text-slate-600 text-sm font-medium
                              rounded-xl text-center hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-500 uppercase
                              text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">No</th>
                        <th class="px-6 py-4 font-semibold">Nama Supplier</th>
                        <th class="px-6 py-4 font-semibold">Kontak Person</th>
                        <th class="px-6 py-4 font-semibold">Telepon</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold text-center">
                            Transaksi
                        </th>

                        @if(auth()->user()->role->slug === 'admin')
                            <th class="px-6 py-4 font-semibold text-center">
                                Aksi
                            </th>
                        @endif
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($suppliers as $index => $supplier)
                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                {{ $suppliers->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-blue-50
                                                flex items-center justify-center">
                                        <i data-lucide="truck"
                                           class="w-5 h-5 text-blue-600"></i>
                                    </div>

                                    <span class="font-semibold text-slate-800">
                                        {{ $supplier->name }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $supplier->contact_person ?: '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $supplier->phone ?: '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $supplier->email ?: '-' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-lg bg-blue-50
                                             text-blue-700 font-semibold text-xs">
                                    {{ $supplier->transactions_count }}
                                </span>
                            </td>

                            @if(auth()->user()->role->slug === 'admin')
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                           class="p-2 rounded-lg text-blue-600
                                                  hover:bg-blue-50"
                                           title="Edit supplier">
                                            <i data-lucide="pencil"
                                               class="w-4 h-4"></i>
                                        </a>

                                        <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="p-2 rounded-lg text-red-600
                                                           hover:bg-red-50"
                                                    title="Hapus supplier">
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
                            <td colspan="{{ auth()->user()->role->slug === 'admin' ? 7 : 6 }}"
                                class="px-6 py-16 text-center">

                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-2xl bg-slate-100
                                                flex items-center justify-center mb-4">
                                        <i data-lucide="truck"
                                           class="w-8 h-8 text-slate-400"></i>
                                    </div>

                                    <h3 class="text-base font-semibold text-slate-700">
                                        Belum Ada Supplier
                                    </h3>

                                    <p class="text-sm text-slate-400 mt-1">
                                        Data supplier belum tersedia.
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
            {{ $suppliers->links() }}
        </div>

    </div>

</div>

@endsection
