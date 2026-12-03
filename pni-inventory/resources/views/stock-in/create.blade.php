
@extends('layouts.app')

@section('title', 'Ajukan Barang Masuk - Inventory Control')
@section('page-title', 'Ajukan Barang Masuk')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Pengajuan Barang Masuk</h1>
        <p class="text-sm text-slate-500 mt-1">
            Isi data penerimaan barang untuk diajukan kepada Supervisor.
        </p>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <p class="font-semibold mb-1">Periksa kembali data berikut:</p>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('stock-in.store') }}" method="POST"
          class="space-y-6">
        @csrf

        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">
            <h2 class="font-semibold text-slate-800">Informasi Penerimaan</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Supplier <span class="text-red-500">*</span>
                    </label>
                    <select name="supplier_id" required
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">Pilih supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Tanggal Transaksi <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="transaction_date"
                           value="{{ old('transaction_date', date('Y-m-d')) }}"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Keterangan
                </label>
                <textarea name="notes" rows="3"
                          placeholder="Keterangan penerimaan barang..."
                          class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-slate-800">Daftar Produk</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Tambahkan produk yang diterima dari supplier.
                    </p>
                </div>

                <button type="button" id="add-product"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-sm font-semibold">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Produk
                </button>
            </div>

            <div id="product-list" class="space-y-4">
                <div class="product-row grid grid-cols-1 md:grid-cols-12 gap-3 p-4 bg-slate-50 rounded-xl">
                    <div class="md:col-span-5">
                        <label class="block text-xs font-medium text-slate-600 mb-2">Produk</label>
                        <select name="details[0][product_id]" required
                                class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                            <option value="">Pilih produk</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->code }} - {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-2">Jumlah</label>
                        <input type="number" name="details[0][quantity]"
                               min="0.001" step="0.001" required placeholder="0"
                               class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-2">Harga Satuan</label>
                        <input type="number" name="details[0][unit_price]"
                               min="0" step="0.01" placeholder="0"
                               class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-xs font-medium text-slate-600 mb-2">Catatan Item</label>
                        <input type="text" name="details[0][notes]"
                               placeholder="Opsional"
                               class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
            <a href="{{ route('stock-in.index') }}"
               class="px-5 py-3 text-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-semibold">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                Ajukan Barang Masuk
            </button>
        </div>
    </form>
</div>

<template id="product-template">
    <div class="product-row grid grid-cols-1 md:grid-cols-12 gap-3 p-4 bg-slate-50 rounded-xl">
        <div class="md:col-span-5">
            <label class="block text-xs font-medium text-slate-600 mb-2">Produk</label>
            <select data-field="product_id" required
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                <option value="">Pilih produk</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->code }} - {{ $product->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-slate-600 mb-2">Jumlah</label>
            <input type="number" data-field="quantity" min="0.001"
                   step="0.001" required placeholder="0"
                   class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-slate-600 mb-2">Harga Satuan</label>
            <input type="number" data-field="unit_price" min="0"
                   step="0.01" placeholder="0"
                   class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-medium text-slate-600 mb-2">Catatan</label>
            <input type="text" data-field="notes" placeholder="Opsional"
                   class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
        </div>

        <div class="md:col-span-1 flex items-end">
            <button type="button" data-remove
                    class="w-full px-3 py-2.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 text-sm">
                Hapus
            </button>
        </div>
    </div>
</template>

@push('scripts')
<script>
    let productIndex = 1;

    document.getElementById('add-product').addEventListener('click', function () {
        const template = document.getElementById('product-template');
        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.product-row');

        row.querySelectorAll('[data-field]').forEach(function (field) {
            field.name = `details[${productIndex}][${field.dataset.field}]`;
        });

        row.querySelector('[data-remove]').addEventListener('click', function () {
            row.remove();
        });

        document.getElementById('product-list').appendChild(clone);
        productIndex++;
    });
</script>
@endpush
@endsection
