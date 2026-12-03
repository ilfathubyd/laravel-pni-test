<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StockOutController extends Controller
{
    public function index()
    {
        $query = StockTransaction::with([
            'submitter',
            'details.product',
        ])->where('type', 'OUT');

        if (auth()->user()->role->slug === 'staff') {
            $query->where('submitted_by', auth()->id());
        }

        $transactions = $query
            ->latest('transaction_date')
            ->latest()
            ->paginate(10);

        return view('stock-out.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('stock-out.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient' => ['required', 'string', 'max:150'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],

            'details' => ['required', 'array', 'min:1'],
            'details.*.product_id' => ['required', 'exists:products,id'],
            'details.*.quantity' => ['required', 'numeric', 'gt:0'],
            'details.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            // Gabungkan jumlah jika produk yang sama dimasukkan lebih dari sekali.
            $requested = [];

            foreach ($validated['details'] as $detail) {
                $id = $detail['product_id'];
                $requested[$id] = ($requested[$id] ?? 0) + (float) $detail['quantity'];
            }

            // Kunci baris produk selama pengecekan agar tidak terjadi race condition.
            $products = Product::whereIn('id', array_keys($requested))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($requested as $productId => $quantity) {
                $product = $products->get($productId);

                if (!$product || !$product->is_active) {
                    throw ValidationException::withMessages([
                        'details' => 'Ada produk yang tidak aktif atau tidak ditemukan.',
                    ]);
                }

                if ((float) $product->current_stock < $quantity) {
                    throw ValidationException::withMessages([
                        'details' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->current_stock}.",
                    ]);
                }
            }

            $transaction = StockTransaction::create([
                'transaction_number' => 'OUT-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'type' => 'OUT',
                'supplier_id' => null,
                'submitted_by' => auth()->id(),
                'approved_by' => null,
                'status' => 'PENDING',
                'transaction_date' => $validated['transaction_date'],
                'recipient' => $validated['recipient'],
                'notes' => $validated['notes'] ?? null,
                'approved_at' => null,
            ]);

            foreach ($validated['details'] as $detail) {
                $transaction->details()->create([
                    'product_id' => $detail['product_id'],
                    'quantity' => $detail['quantity'],
                    'unit_price' => 0,
                    'notes' => $detail['notes'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('stock-out.index')
            ->with('success', 'Pengajuan barang keluar berhasil dibuat dan menunggu persetujuan Supervisor.');
    }
}
