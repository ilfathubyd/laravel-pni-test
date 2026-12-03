
@extends('layouts.app')

@section('title', 'Edit Produk - Inventory Control')
@section('page-title', 'Edit Produk')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Edit Produk</h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi produk inventaris.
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

    <form action="{{ route('products.update', $product->id) }}"
          method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">

            <div>
                <h2 class="font-semibold text-slate-800">Informasi Produk</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Perbarui identitas dan kategori produk.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Kode Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="code"
                           value="{{ old('code', $product->code) }}"
                           required maxlength="50"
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
                           value="{{ old('name', $product->name) }}"
                           required maxlength="150"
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
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                                {{ old('unit', $product->unit) == $unit ? 'selected' : '' }}>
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
                    Atur batas minimum dan lokasi penyimpanan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Minimum Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="minimum_stock"
                           value="{{ old('minimum_stock', $product->minimum_stock) }}"
                           min="0" step="0.001" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl
                                  text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('minimum_stock')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Lokasi Penyimpanan
                    </label>
                    <input type="text" name="location"
                           value="{{ old('location', $product->location) }}"
                           maxlength="100"
                           placeholder="Contoh: Rak A-01"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl
                                  text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('location')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Stok saat ini --}}
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                <p class="text-xs text-slate-500">Stok Saat Ini</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-2xl font-bold text-slate-800">
                        {{ number_format((float) $product->current_stock, 3, ',', '.') }}
                    </span>
                    <span class="text-sm text-slate-500">{{ $product->unit }}</span>
                </div>
                <p class="text-xs text-slate-400 mt-2">
                    Stok hanya dapat berubah melalui transaksi barang masuk atau keluar
                    yang telah disetujui Supervisor.
                </p>
            </div>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}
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
                Perbarui Produk
            </button>
        </div>
    </form>
</div>
@endsection
