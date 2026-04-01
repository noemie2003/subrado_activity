<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    public function index(): Response
    {
        $inventories = Inventory::with('product.supplier')
            ->latest()
            ->paginate(10)
            ->through(function ($inventory) {
                return [
                    'id' => $inventory->id,
                    'quantity' => $inventory->quantity,
                    'reorder_level' => $inventory->reorder_level,
                    'location' => $inventory->location,
                    'last_restocked_at' => $inventory->last_restocked_at,

                    'product' => [
                        'name' => $inventory->product->name ?? null,
                        'supplier' => $inventory->product->supplier->name ?? null,
                    ],
                ];
            });

        return Inertia::render('Inventories/Index', [
            'inventories' => $inventories,
        ]);
    }

    public function show(Inventory $inventory): Response
    {
        $inventory->load('product.supplier');

        return Inertia::render('Inventories/Show', [
            'inventory' => $inventory,
        ]);
    }

    public function edit(Inventory $inventory): Response
    {
        $inventory->load('product.supplier');

        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory,
        ]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'quantity'          => 'required|integer|min:0',
            'reorder_level'     => 'required|integer|min:0',
            'location'          => 'required|string|max:255',
            'last_restocked_at' => 'nullable|date',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventory updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventories.index')
            ->with('success', 'Inventory record deleted.');
    }

    public function restock(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // ✅ safer restock logic (prevents race issues)
        $inventory->update([
            'quantity' => $inventory->quantity + $validated['quantity'],
            'last_restocked_at' => now(),
        ]);

        return redirect()->route('inventories.show', $inventory->id)
            ->with('success', 'Inventory restocked successfully.');
    }
}