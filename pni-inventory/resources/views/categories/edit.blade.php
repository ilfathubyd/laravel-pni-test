
@extends('layouts.app')

@section('title', 'Edit Kategori - Inventory Control')
@section('page-title', 'Edit Kategori')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Edit Kategori
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi kategori produk inventaris.
        </p>
    </div>

    {{-- Error Validation --}}
    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <div class="flex items-center gap-2 font-semibold mb-2">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                Terdapat kesalahan input
            </div>

            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('categories.update', $category->id) }}"
          method="POST"
          class="space-y-6">

        @csrf
        @method('PUT')

        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

            {{-- Form Header --}}
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-50
                                flex items-center justify-center">
                        <i data-lucide="layers" class="w-5 h-5 text-blue-600"></i>
                    </div>

                    <div>
                        <h2 class="font-semibold text-slate-800">
                            Informasi Kategori
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Perbarui data kategori yang dipilih.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Form Body --}}
            <div class="p-6 space-y-5">

                {{-- Nama Kategori --}}
                <div>
                    <label for="name"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Nama Kategori
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        placeholder="Contoh: Elektronik, ATK, Peralatan"
                        maxlength="100"
                        required
                        autofocus
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl
                               text-sm text-slate-700 placeholder:text-slate-400
                               focus:outline-none focus:ring-2 focus:ring-blue-500
                               focus:border-blue-500 @error('name') border-red-400 @enderror"
                    >

                    @error('name')
                        <p class="text-xs text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="description"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Deskripsi
                        <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="500"
                        placeholder="Masukkan deskripsi atau keterangan kategori..."
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl
                               text-sm text-slate-700 placeholder:text-slate-400
                               focus:outline-none focus:ring-2 focus:ring-blue-500
                               focus:border-blue-500 resize-none @error('description') border-red-400 @enderror"
                    >{{ old('description', $category->description) }}</textarea>

                    @error('description')
                        <p class="text-xs text-red-600 mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="pt-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300
                                   text-blue-600 focus:ring-blue-500"
                        >

                        <div>
                            <p class="text-sm font-medium text-slate-700">
                                Aktifkan kategori
                            </p>
                            <p class="text-xs text-slate-400 mt-1">
                                Kategori aktif dapat digunakan ketika menambahkan produk.
                            </p>
                        </div>
                    </label>
                </div>

            </div>

            {{-- Form Footer --}}
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100
                        flex flex-col-reverse sm:flex-row justify-between gap-3">

                <div class="text-xs text-slate-400 flex items-center">
                    ID Kategori: #{{ $category->id }}
                </div>

                <div class="flex flex-col-reverse sm:flex-row gap-3">
                    <a href="{{ route('categories.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-200
                              bg-white text-slate-600 text-sm font-semibold
                              text-center hover:bg-slate-100 transition">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2
                               px-5 py-2.5 rounded-xl bg-blue-600
                               hover:bg-blue-700 text-white text-sm
                               font-semibold transition">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Perbarui Kategori
                    </button>
                </div>

            </div>

        </div>
    </form>
</div>
@endsection
