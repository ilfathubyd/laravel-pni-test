
@extends('layouts.app')

@section('title', 'Barang Keluar - Inventory Control')
@section('page-title', 'Barang Keluar')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Barang Keluar</h1>
            <p class="text-sm text-slate-500 mt-1">
                Riwayat dan pengajuan pengeluaran barang dari gudang.
            </p>
        </div>

        <a href="{{ route('stock-out.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600
                  hover:bg-blue-700 text-white text-sm font-semibold rounded-xl">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Ajukan Barang Keluar
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">

        <div class="p-5 border-b border-slate-100">
            <h2 class="font-semibold text-slate-800">Daftar Transaksi Barang Keluar</h2>
            <p class="text-xs text-slate-500 mt-1">
                Stok hanya berkurang setelah pengajuan disetujui Supervisor.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nomor Transaksi</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Penerima</th>
                        <th class="px-6 py-4">Jumlah Item</th>
                        <th class="px-6 py-4">Pengaju</th>
                        <th class="px-6 py-4 text-center">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $index => $transaction)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-slate-500">
                                {{ $transactions->firstItem() + $index }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $transaction->transaction_number }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $transaction->recipient ?: '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $transaction->details->count() }} item
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $transaction->submitter->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($transaction->status === 'PENDING')
                                    <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                        Menunggu
                                    </span>
                                @elseif($transaction->status === 'APPROVED')
                                    <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                        Disetujui
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <i data-lucide="package-open"
                                   class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                                <p class="font-semibold text-slate-700">
                                    Belum ada transaksi barang keluar
                                </p>
                                <p class="text-sm text-slate-400 mt-1">
                                    Pengajuan barang keluar akan tampil di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-slate-100">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
