
@extends('layouts.app')

@section('title', 'Persetujuan Transaksi')
@section('page-title', 'Persetujuan Transaksi')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Persetujuan Transaksi
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Periksa dan proses pengajuan barang masuk maupun barang keluar.
        </p>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Summary --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-amber-100 p-3 text-amber-600">
                    <i data-lucide="clock" class="h-6 w-6"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Menunggu Persetujuan</p>
                    <h3 class="text-2xl font-bold text-slate-800">
                        {{ $transactions->total() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="flex items-center gap-3">
                <div class="rounded-lg bg-blue-100 p-3 text-blue-600">
                    <i data-lucide="clipboard-list" class="h-6 w-6"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Halaman Saat Ini</p>
                    <h3 class="text-2xl font-bold text-slate-800">
                        {{ $transactions->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Transaction List --}}
    <div class="space-y-4">

        @forelse($transactions as $transaction)

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

                {{-- Card Header --}}
                <div class="flex flex-col gap-3 border-b border-slate-200 bg-slate-50 p-5 sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-bold text-slate-800">
                                {{ $transaction->transaction_number }}
                            </h3>

                            @if($transaction->type === 'IN')
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Barang Masuk
                                </span>
                            @else
                                <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">
                                    Barang Keluar
                                </span>
                            @endif

                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                {{ $transaction->status }}
                            </span>
                        </div>

                        <p class="mt-2 text-xs text-slate-500">
                            Tanggal Transaksi:
                            {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                        </p>
                    </div>

                    <span class="text-xs text-slate-500">
                        Diajukan oleh:
                        <strong class="text-slate-700">
                            {{ $transaction->submitter->name ?? '-' }}
                        </strong>
                    </span>

                </div>

                {{-- Transaction Information --}}
                <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">

                    @if($transaction->type === 'IN')
                        <div>
                            <p class="text-xs text-slate-500">Supplier</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $transaction->supplier->name ?? '-' }}
                            </p>
                        </div>
                    @else
                        <div>
                            <p class="text-xs text-slate-500">Penerima</p>
                            <p class="mt-1 font-semibold text-slate-800">
                                {{ $transaction->recipient ?? '-' }}
                            </p>
                        </div>
                    @endif

                    <div>
                        <p class="text-xs text-slate-500">Jumlah Jenis Produk</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $transaction->details->count() }} jenis
                        </p>
                    </div>

                    @if($transaction->notes)
                        <div class="sm:col-span-2">
                            <p class="text-xs text-slate-500">Catatan</p>
                            <p class="mt-1 text-sm text-slate-700">
                                {{ $transaction->notes }}
                            </p>
                        </div>
                    @endif

                </div>

                {{-- Product Details --}}
                <div class="px-5 pb-5">
                    <h4 class="mb-3 text-sm font-bold text-slate-700">
                        Detail Produk
                    </h4>

                    <div class="overflow-x-auto rounded-lg border border-slate-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-slate-600">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">Produk</th>
                                    <th class="px-4 py-3 font-semibold">Kode</th>
                                    <th class="px-4 py-3 font-semibold">Jumlah</th>
                                    @if($transaction->type === 'IN')
                                        <th class="px-4 py-3 font-semibold">Harga Satuan</th>
                                    @endif
                                    <th class="px-4 py-3 font-semibold">Catatan</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach($transaction->details as $detail)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-slate-800">
                                            {{ $detail->product->name ?? 'Produk tidak ditemukan' }}
                                        </td>

                                        <td class="px-4 py-3 text-slate-500">
                                            {{ $detail->product->code ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3 font-semibold text-slate-800">
                                            {{ number_format((float) $detail->quantity, 3, ',', '.') }}
                                            {{ $detail->product->unit ?? '' }}
                                        </td>

                                        @if($transaction->type === 'IN')
                                            <td class="px-4 py-3 text-slate-600">
                                                Rp {{ number_format((float) $detail->unit_price, 0, ',', '.') }}
                                            </td>
                                        @endif

                                        <td class="px-4 py-3 text-slate-500">
                                            {{ $detail->notes ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Approval Actions --}}
                <div class="flex flex-col gap-3 border-t border-slate-200 bg-slate-50 p-5 sm:flex-row sm:justify-end">

                    {{-- Reject Button --}}
                    <button
                        type="button"
                        onclick="openRejectModal({{ $transaction->id }}, '{{ addslashes($transaction->transaction_number) }}')"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-red-300 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                        <i data-lucide="x-circle" class="h-4 w-4"></i>
                        Tolak
                    </button>

                    {{-- Approve Form --}}
                    <form
                        action="{{ route('approvals.approve', $transaction->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menyetujui transaksi ini? Stok akan langsung diperbarui.')">

                        @csrf

                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                            <i data-lucide="check-circle" class="h-4 w-4"></i>
                            Setujui Transaksi
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="rounded-xl border border-slate-200 bg-white px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <i data-lucide="clipboard-check" class="h-8 w-8"></i>
                </div>

                <h3 class="font-semibold text-slate-800">
                    Tidak Ada Pengajuan
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Belum ada transaksi yang menunggu persetujuan.
                </p>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div>
        {{ $transactions->links() }}
    </div>

</div>

{{-- Reject Modal --}}
<div id="rejectModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">

    <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">

        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-800">
                Tolak Transaksi
            </h3>

            <button type="button" onclick="closeRejectModal()"
                    class="text-slate-400 hover:text-slate-700">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        <p class="mb-4 text-sm text-slate-500">
            Masukkan alasan penolakan untuk transaksi
            <strong id="rejectTransactionNumber" class="text-slate-700"></strong>.
        </p>

        <form id="rejectForm" method="POST">
            @csrf

            <label class="mb-2 block text-sm font-medium text-slate-700">
                Alasan Penolakan
            </label>

            <textarea
                name="rejection_reason"
                rows="4"
                required
                maxlength="1000"
                placeholder="Tuliskan alasan penolakan..."
                class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"></textarea>

            <div class="mt-5 flex justify-end gap-3">
                <button
                    type="button"
                    onclick="closeRejectModal()"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Batal
                </button>

                <button
                    type="submit"
                    class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                    Konfirmasi Penolakan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openRejectModal(id, transactionNumber) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');

        form.action = `/approvals/${id}/reject`;

        document.getElementById('rejectTransactionNumber').textContent =
            transactionNumber;

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        lucide.createIcons();
    }

    function closeRejectModal() {
        const modal = document.getElementById('rejectModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
