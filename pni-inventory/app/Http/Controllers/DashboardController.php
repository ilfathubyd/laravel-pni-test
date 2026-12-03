<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\StockTransaction;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $role = $user->role->slug;

        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $totalSuppliers = Supplier::count();

        $lowStock = Product::whereColumn(
            'current_stock',
            '<=',
            'minimum_stock'
        )->where('current_stock', '>', 0)->count();

        $outOfStock = Product::where(
            'current_stock',
            '<=',
            0
        )->count();

        $pendingApprovals = StockTransaction::where(
            'status',
            'PENDING'
        )->count();

        $todayIn = StockMovement::where(
            'movement_type',
            'IN'
        )->whereDate('created_at', today())
            ->sum('quantity');

        $todayOut = StockMovement::where(
            'movement_type',
            'OUT'
        )->whereDate('created_at', today())
            ->sum('quantity');

        $recentTransactions = StockTransaction::with([
            'submitter',
            'details.product',
        ])
            ->when(
                $role === 'staff',
                fn ($query) => $query->where('submitted_by', $user->id)
            )
            ->latest()
            ->limit(6)
            ->get();

        $lowStockProducts = Product::whereColumn(
            'current_stock',
            '<=',
            'minimum_stock'
        )
            ->where('is_active', true)
            ->orderBy('current_stock')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'role',
            'totalProducts',
            'totalCategories',
            'totalSuppliers',
            'lowStock',
            'outOfStock',
            'pendingApprovals',
            'todayIn',
            'todayOut',
            'recentTransactions',
            'lowStockProducts'
        ));
    }
}