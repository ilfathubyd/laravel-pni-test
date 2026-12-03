
@extends('layouts.app')

@section('title', 'Edit Supplier - Inventory Control')
@section('page-title', 'Edit Supplier')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Edit Supplier
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Perbarui informasi supplier yang terdaftar dalam sistem.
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
    <form action="{{ route('suppliers.update', $supplier->id) }}"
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
                        <i data-lucide="truck" class="w-5 h-5 text-blue-600"></i>
                    </div>

                    <div>
                        <h2 class="font-semibold text-slate-800">
                            Informasi Supplier
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Perbarui identitas dan informasi kontak supplier.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Form Body --}}
            <div class="p-6 space-y-5">

                {{-- Nama Supplier --}}
                <div>
                    <label for="name"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Nama Supplier
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $supplier->name) }}"
                        placeholder="Contoh: PT Sumber Makmur"
                        maxlength="150"
                        required
                        autofocus
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl
                               text-sm text-slate-700 placeholder:text-slate-400
                               focus:outline-none focus:ring-2 focus:ring-blue-500
                               focus:border-blue-500 @error('name') border-red-400 @enderror"
                    >

                    @error('name')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Contact Person --}}
                <div>
                    <label for="contact_person"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Nama Kontak / PIC
                    </label>

                    <input
                        type="text"
                        id="contact_person"
                        name="contact_person"
                        value="{{ old('contact_person', $supplier->contact_person) }}"
                        placeholder="Nama orang yang dapat dihubungi"
                        maxlength="100"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl
                               text-sm text-slate-700 placeholder:text-slate-400
                               focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                    @error('contact_person')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone & Email --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label for="phone"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Nomor Telepon
                        </label>

                        <div class="relative">
                            <i data-lucide="phone"
                               class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>

                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="{{ old('phone', $supplier->phone) }}"
                                placeholder="08xxxxxxxxxx"
                                maxlength="30"
                                class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl
                                       text-sm focus:outline-none focus:ring-2
                                       focus:ring-blue-500"
                            >
                        </div>

                        @error('phone')
                            <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Email
                        </label>

                        <div class="relative">
                            <i data-lucide="mail"
                               class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $supplier->email) }}"
                                placeholder="supplier@email.com"
                                maxlength="150"
                                class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl
                                       text-sm focus:outline-none focus:ring-2
                                       focus:ring-blue-500"
                            >
                        </div>

                        @error('email')
                            <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Address --}}
                <div>
                    <label for="address"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Alamat Supplier
                    </label>

                    <textarea
                        id="address"
                        name="address"
                        rows="4"
                        maxlength="500"
                        placeholder="Masukkan alamat lengkap supplier..."
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl
                               text-sm text-slate-700 placeholder:text-slate-400
                               focus:outline-none focus:ring-2 focus:ring-blue-500
                               resize-none"
                    >{{ old('address', $supplier->address) }}</textarea>

                    @error('address')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100
                        flex flex-col-reverse sm:flex-row justify-between gap-3">

                <div class="text-xs text-slate-400 flex items-center">
                    ID Supplier: #{{ $supplier->id }}
                </div>

                <div class="flex flex-col-reverse sm:flex-row gap-3">

                    <a href="{{ route('suppliers.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-200
                              bg-white text-slate-600 text-sm font-semibold
                              text-center hover:bg-slate-100 transition">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2
                                   px-5 py-2.5 rounded-xl bg-blue-600
                                   hover:bg-blue-700 text-white text-sm
                                   font-semibold transition">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        Perbarui Supplier
                    </button>

                </div>

            </div>

        </div>
    </form>
</div>
@endsection
