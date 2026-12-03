<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    /**
     * Menampilkan daftar supplier.
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        // Pencarian supplier
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $suppliers = $query
            ->withCount('transactions')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Form tambah supplier.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    private function generateSupplierCode(): string
{
    $lastSupplier = Supplier::withTrashed()
        ->orderBy('id', 'desc')
        ->first();

    $nextNumber = $lastSupplier ? $lastSupplier->id + 1 : 1;

    return 'SUP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
}
    /**
     * Simpan supplier baru.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:150',
        'contact_person' => 'nullable|string|max:100',
        'phone' => 'nullable|string|max:30',
        'email' => 'nullable|email|max:150',
        'address' => 'nullable|string|max:500',
    ]);

    $validated['code'] = $this->generateSupplierCode();

    Supplier::create($validated);

    return redirect()
        ->route('suppliers.index')
        ->with('success', 'Supplier berhasil ditambahkan.');
}

    /**
     * Form edit supplier.
     */
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    /**
     * Perbarui supplier.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama supplier wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $supplier->update($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    /**
     * Hapus supplier.
     */
    public function destroy(Supplier $supplier)
    {
        // Supplier yang sudah memiliki transaksi tidak boleh dihapus.
        if ($supplier->transactions()->exists()) {
            return redirect()
                ->route('suppliers.index')
                ->with(
                    'error',
                    'Supplier tidak dapat dihapus karena sudah memiliki transaksi.'
                );
        }

        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}

