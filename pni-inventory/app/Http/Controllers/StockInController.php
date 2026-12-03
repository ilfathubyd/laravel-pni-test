<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StockInController extends Controller
{
    public function index()
    {
        $query = StockTransaction::with([
            'supplier',
            'submitter',
            'details.product',
        ])->where('type', 'IN');

        // Staff hanya melihat transaksi yang dia ajukan.
        if (auth()->user()->role->slug === 'staff') {
            $query->where('submitted_by', auth()->id());
        }

        $transactions = $query
            ->latest('transaction_date')
            ->latest()
            ->paginate(10);

        return view('stock-in.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        $suppliers = Supplier::orderBy('name')->get();

        return view('stock-in.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'transaction_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],

            'details' => ['required', 'array', 'min:1'],
            'details.*.product_id' => ['required', 'exists:products,id'],
            'details.*.quantity' => ['required', 'numeric', 'gt:0'],
            'details.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'details.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $transaction = StockTransaction::create([
                'transaction_number' => 'IN-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'type' => 'IN',
                'supplier_id' => $validated['supplier_id'],
                'submitted_by' => auth()->id(),
                'approved_by' => null,
                'status' => 'PENDING',
                'transaction_date' => $validated['transaction_date'],
                'recipient' => null,
                'notes' => $validated['notes'] ?? null,
                'approved_at' => null,
            ]);

            foreach ($validated['details'] as $detail) {
                $transaction->details()->create([
                    'product_id' => $detail['product_id'],
                    'quantity' => $detail['quantity'],
                    'unit_price' => $detail['unit_price'] ?? 0,
                    'notes' => $detail['notes'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('stock-in.index')
            ->with('success', 'Pengajuan barang masuk berhasil dibuat dan menunggu persetujuan Supervisor.');
    }
}
