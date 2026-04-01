<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Supplier;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'suppliers'   => Supplier::count(),
                'products'    => Product::count(),
                'inventories' => Inventory::count(),

                // ✅ safer low stock logic
                'lowStock' => Inventory::whereColumn('quantity', '<=', 'reorder_level')
                                        ->whereNotNull('reorder_level')
                                        ->count(),
            ],
        ]);
    }
}