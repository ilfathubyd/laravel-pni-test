
@extends('layouts.app')

@section('title', 'Tambah Produk - Inventory Control')
@section('page-title', 'Tambah Produk')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Tambah Produk</h1>
        <p class="text-sm text-slate-500 mt-1">
            Masukkan informasi produk baru ke dalam inventaris.
        </p>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <p class="font-semibold mb-2">Terdapat kesalahan input:</p>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST"
          class="space-y-6">
        @csrf

        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">

            <div>
                <h2 class="font-semibold text-slate-800">Informasi Produk</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Informasi dasar dan identitas produk.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Kode Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="code"
                           value="{{ old('code') }}" required maxlength="50"
                           placeholder="Contoh: PRD-001"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl
                                  text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('code')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name"
                           value="{{ old('name') }}" required maxlength="150"
                           placeholder="Masukkan nama produk"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl
                                  text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id" required
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl
                                   text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Satuan <span class="text-red-500">*</span>
                    </label>
                    <select name="unit" required
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl
                                   text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih satuan</option>
                        @foreach(['Pcs', 'Unit', 'Box', 'Pack', 'Kg', 'Gram', 'Liter', 'Meter', 'Roll', 'Dus'] as $unit)
                            <option value="{{ $unit }}"
                                {{ old('unit') == $unit ? 'selected' : '' }}>
                                {{ $unit }}
                            </option>
                        @endforeach
                    </select>
                    @error('unit')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">

            <div>
                <h2 class="font-semibold text-slate-800">Pengaturan Persediaan</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Tentukan batas minimum stok dan lokasi penyimpanan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Minimum Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="minimum_stock"
                           value="{{ old('minimum_stock', 0) }}"
                           min="0" step="0.001" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl
                                  text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('minimum_stock')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-slate-400 mt-1">
                        Sistem akan memberi status menipis jika stok mencapai batas ini.
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Lokasi Penyimpanan
                    </label>
                    <input type="text" name="location"
                           value="{{ old('location') }}"
                           maxlength="100"
                           placeholder="Contoh: Rak A-01"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl
                                  text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('location')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">
                <div class="flex gap-3">
                    <i data-lucide="info" class="w-5 h-5 text-blue-600 shrink-0"></i>
                    <div>
                        <p class="text-sm font-semibold text-blue-800">
                            Stok awal produk
                        </p>
                        <p class="text-xs text-blue-700 mt-1">
                            Produk baru akan memiliki stok 0. Untuk menambahkan stok,
                            gunakan menu Barang Masuk dan ajukan persetujuan Supervisor.
                        </p>
                    </div>
                </div>
            </div>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', '1') ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <span class="text-sm font-medium text-slate-700">
                    Aktifkan produk
                </span>
            </label>

        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
            <a href="{{ route('products.index') }}"
               class="px-5 py-3 text-center rounded-xl border border-slate-200
                      text-slate-600 hover:bg-slate-50 text-sm font-semibold">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700
                           text-white text-sm font-semibold">
                Simpan Produk
            </button>
        </div>
    </form>
</div>
@endsection
