<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    /**
     * Memastikan hanya Supervisor yang dapat mengakses approval.
     */
    private function authorizeSupervisor(): void
    {
        abort_unless(
            auth()->user()?->role?->slug === 'spv',
            403,
            'Anda tidak memiliki akses untuk melakukan persetujuan.'
        );
    }

    /**
     * Menampilkan daftar transaksi yang menunggu persetujuan.
     */
    public function index()
    {
        $this->authorizeSupervisor();

        $transactions = StockTransaction::with([
            'supplier',
            'submitter',
            'details.product',
        ])
            ->where('status', 'PENDING')
            ->latest('transaction_date')
            ->paginate(10);

        return view('approvals.index', compact('transactions'));
    }

    /**
     * Menyetujui transaksi Stock In atau Stock Out.
     */
    public function approve(StockTransaction $transaction)
    {
        $this->authorizeSupervisor();

        DB::transaction(function () use ($transaction) {

            // Kunci transaksi agar tidak disetujui dua kali.
            $transaction = StockTransaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaction->status !== 'PENDING') {
                abort(422, 'Transaksi ini sudah diproses sebelumnya.');
            }

            $details = $transaction->details()
                ->orderBy('product_id')
                ->get();

            if ($details->isEmpty()) {
                abort(422, 'Transaksi tidak memiliki detail produk.');
            }

            // Ambil seluruh produk dan kunci berdasarkan urutan ID.
            $productIds = $details->pluck('product_id')
                ->unique()
                ->sort()
                ->values();

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                abort(422, 'Ada produk dalam transaksi yang tidak ditemukan.');
            }

            // Proses setiap detail transaksi.
            foreach ($details as $detail) {

                $product = $products->get($detail->product_id);

                $quantity = (float) $detail->quantity;
                $stockBefore = (float) $product->current_stock;

                if ($quantity <= 0) {
                    abort(422, 'Jumlah transaksi harus lebih dari nol.');
                }

                if ($transaction->type === 'IN') {

                    $stockAfter = $stockBefore + $quantity;

                } elseif ($transaction->type === 'OUT') {

                    if ($stockBefore < $quantity) {
                        abort(
                            422,
                            "Stok produk {$product->name} tidak mencukupi."
                        );
                    }

                    $stockAfter = $stockBefore - $quantity;

                } else {
                    abort(422, 'Jenis transaksi tidak valid.');
                }

                // Perbarui stok produk.
                $product->current_stock = $stockAfter;
                $product->save();

                // Simpan riwayat pergerakan stok.
                StockMovement::create([
                    'product_id' => $product->id,
                    'transaction_detail_id' => $detail->id,
                    'movement_type' => $transaction->type,
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                ]);
            }

            // Perbarui status transaksi.
            $transaction->status = 'APPROVED';
            $transaction->approved_by = auth()->id();
            $transaction->approved_at = now();
            $transaction->rejection_reason = null;
            $transaction->save();
        });

        return redirect()
            ->route('approvals.index')
            ->with('success', 'Transaksi berhasil disetujui dan stok telah diperbarui.');
    }

    /**
     * Menolak transaksi.
     */
    public function reject(Request $request, StockTransaction $transaction)
    {
        $this->authorizeSupervisor();

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($transaction, $validated) {

            $transaction = StockTransaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaction->status !== 'PENDING') {
                abort(422, 'Transaksi ini sudah diproses sebelumnya.');
            }

            $transaction->status = 'REJECTED';
            $transaction->approved_by = auth()->id();
            $transaction->rejection_reason = $validated['rejection_reason'];
            $transaction->approved_at = now();

            $transaction->save();
        });

        return redirect()
            ->route('approvals.index')
            ->with('success', 'Transaksi berhasil ditolak.');
    }
}