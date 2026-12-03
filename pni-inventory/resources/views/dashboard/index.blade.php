
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="space-y-7">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-blue-600">
                INVENTORY MANAGEMENT SYSTEM
            </p>

            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">
                Dashboard Overview
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Selamat datang, {{ auth()->user()->name }}.
                Pantau aktivitas dan kondisi inventaris hari ini.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
            <div class="rounded-lg bg-blue-50 p-2 text-blue-600">
                <i data-lucide="calendar-days" class="h-5 w-5"></i>
            </div>

            <div>
                <p class="text-xs text-slate-400">Hari ini</p>
                <p class="text-sm font-semibold text-slate-700">
                    {{ now()->translatedFormat('d F Y') }}
                </p>
            </div>
        </div>
    </div>


    {{-- MAIN STATISTICS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Total Products --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="rounded-xl bg-blue-50 p-3 text-blue-600">
                    <i data-lucide="package" class="h-6 w-6"></i>
                </div>

                <span class="text-xs font-medium text-slate-400">
                    INVENTARIS
                </span>
            </div>

            <p class="mt-5 text-sm font-medium text-slate-500">
                Total Jenis Barang
            </p>

            <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-800">
                {{ number_format($totalProducts) }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Produk terdaftar dalam sistem
            </p>
        </div>


        {{-- Categories --}}
        @if($role === 'admin')
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="rounded-xl bg-violet-50 p-3 text-violet-600">
                    <i data-lucide="tags" class="h-6 w-6"></i>
                </div>

                <span class="text-xs font-medium text-slate-400">
                    MASTER DATA
                </span>
            </div>

            <p class="mt-5 text-sm font-medium text-slate-500">
                Kategori Barang
            </p>

            <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-800">
                {{ number_format($totalCategories) }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Kategori produk terdaftar
            </p>
        </div>
        @endif


        {{-- Suppliers --}}
        @if($role === 'admin')
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                    <i data-lucide="truck" class="h-6 w-6"></i>
                </div>

                <span class="text-xs font-medium text-slate-400">
                    PEMASOK
                </span>
            </div>

            <p class="mt-5 text-sm font-medium text-slate-500">
                Total Supplier
            </p>

            <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-800">
                {{ number_format($totalSuppliers) }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Supplier terdaftar
            </p>
        </div>
        @endif


        {{-- Pending Approval --}}
        @if(in_array($role, ['admin', 'spv']))
        <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="rounded-xl bg-amber-100 p-3 text-amber-700">
                    <i data-lucide="clipboard-check" class="h-6 w-6"></i>
                </div>

                <span class="text-xs font-medium text-amber-600">
                    PERLU TINDAKAN
                </span>
            </div>

            <p class="mt-5 text-sm font-medium text-slate-500">
                Pending Approval
            </p>

            <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-800">
                {{ number_format($pendingApprovals) }}
            </h2>

            <a href="{{ $role === 'spv' ? route('approvals.index') : route('stock-in.index') }}"
               class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-amber-700 hover:text-amber-800">
                Lihat pengajuan
                <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
            </a>
        </div>
        @endif

    </div>


    {{-- STOCK CONDITION --}}
    <div>
        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Kondisi Persediaan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Ringkasan kondisi stok barang saat ini.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            {{-- Low Stock --}}
            <div class="flex items-center justify-between rounded-2xl border border-orange-200 bg-white p-5 shadow-sm">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Stok Menipis
                    </p>

                    <h3 class="mt-2 text-3xl font-bold text-orange-600">
                        {{ number_format($lowStock) }}
                    </h3>

                    <p class="mt-1 text-xs text-slate-400">
                        Barang mencapai batas minimum stok
                    </p>
                </div>

                <div class="rounded-2xl bg-orange-50 p-4 text-orange-600">
                    <i data-lucide="alert-triangle" class="h-8 w-8"></i>
                </div>
            </div>


            {{-- Out of Stock --}}
            <div class="flex items-center justify-between rounded-2xl border border-red-200 bg-white p-5 shadow-sm">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Stok Habis
                    </p>

                    <h3 class="mt-2 text-3xl font-bold text-red-600">
                        {{ number_format($outOfStock) }}
                    </h3>

                    <p class="mt-1 text-xs text-slate-400">
                        Barang dengan persediaan nol
                    </p>
                </div>

                <div class="rounded-2xl bg-red-50 p-4 text-red-600">
                    <i data-lucide="package-x" class="h-8 w-8"></i>
                </div>
            </div>

        </div>
    </div>


    {{-- STOCK MOVEMENT --}}
    <div>
        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Aktivitas Persediaan
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Total barang yang masuk dan keluar hari ini.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            {{-- Stock In --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="rounded-xl bg-emerald-50 p-3 text-emerald-600">
                        <i data-lucide="arrow-down-to-line" class="h-6 w-6"></i>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">
                            Barang Masuk Hari Ini
                        </p>

                        <h3 class="mt-1 text-2xl font-bold text-emerald-600">
                            {{ number_format($todayIn, 3, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>


            {{-- Stock Out --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="rounded-xl bg-red-50 p-3 text-red-600">
                        <i data-lucide="arrow-up-from-line" class="h-6 w-6"></i>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">
                            Barang Keluar Hari Ini
                        </p>

                        <h3 class="mt-1 text-2xl font-bold text-red-600">
                            {{ number_format($todayOut, 3, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>

        </div>
    </div>


    {{-- RECENT TRANSACTIONS AND LOW STOCK --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">

        {{-- Recent Transactions --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">

            <div class="flex items-center justify-between border-b border-slate-100 p-5">
                <div>
                    <h3 class="font-bold text-slate-800">
                        Transaksi Terbaru
                    </h3>

                    <p class="mt-1 text-xs text-slate-400">
                        Aktivitas transaksi inventaris terkini.
                    </p>
                </div>

                <i data-lucide="history" class="h-5 w-5 text-slate-400"></i>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Nomor Transaksi</th>
                            <th class="px-5 py-4 font-semibold">Jenis</th>
                            <th class="px-5 py-4 font-semibold">Pengaju</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($recentTransactions as $transaction)

                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-semibold text-slate-700">
                                    {{ $transaction->transaction_number }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($transaction->type === 'IN')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        <i data-lucide="arrow-down-left" class="h-3.5 w-3.5"></i>
                                        Barang Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 px-2.5 py-1 text-xs font-semibold text-orange-700">
                                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                                        Barang Keluar
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $transaction->submitter->name ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if($transaction->status === 'APPROVED')
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        Disetujui
                                    </span>
                                @elseif($transaction->status === 'PENDING')
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                        Menunggu
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i data-lucide="inbox" class="h-9 w-9 text-slate-300"></i>

                                    <p class="mt-3 text-sm font-medium text-slate-500">
                                        Belum ada transaksi.
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Transaksi terbaru akan ditampilkan di sini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>


        {{-- Low Stock Products --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center justify-between border-b border-slate-100 p-5">
                <div>
                    <h3 class="font-bold text-slate-800">
                        Perlu Restock
                    </h3>

                    <p class="mt-1 text-xs text-slate-400">
                        Daftar barang dengan stok rendah.
                    </p>
                </div>

                <div class="rounded-lg bg-orange-50 p-2 text-orange-600">
                    <i data-lucide="alert-circle" class="h-5 w-5"></i>
                </div>
            </div>

            <div class="divide-y divide-slate-100 px-5">

                @forelse($lowStockProducts as $product)

                <div class="py-4">

                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-700">
                                {{ $product->name }}
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $product->code }}
                            </p>
                        </div>

                        @if($product->current_stock <= 0)
                            <span class="shrink-0 rounded-full bg-red-50 px-2 py-1 text-[10px] font-semibold text-red-600">
                                HABIS
                            </span>
                        @else
                            <span class="shrink-0 rounded-full bg-orange-50 px-2 py-1 text-[10px] font-semibold text-orange-600">
                                RENDAH
                            </span>
                        @endif
                    </div>

                    <div class="mt-3 flex items-center justify-between text-xs">
                        <span class="text-slate-400">
                            Stok saat ini
                        </span>

                        <span class="font-bold text-slate-700">
                            {{ number_format((float) $product->current_stock, 3, ',', '.') }}
                            {{ $product->unit }}
                        </span>
                    </div>

                    <div class="mt-2 flex items-center justify-between text-xs">
                        <span class="text-slate-400">
                            Minimum stok
                        </span>

                        <span class="text-slate-500">
                            {{ number_format((float) $product->minimum_stock, 3, ',', '.') }}
                            {{ $product->unit }}
                        </span>
                    </div>

                </div>

                @empty

                <div class="py-12 text-center">
                    <i data-lucide="package-check" class="mx-auto h-9 w-9 text-emerald-400"></i>

                    <p class="mt-3 text-sm font-medium text-slate-600">
                        Stok aman
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Tidak ada barang yang perlu direstock.
                    </p>
                </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    lucide.createIcons();
</script>
@endpush
