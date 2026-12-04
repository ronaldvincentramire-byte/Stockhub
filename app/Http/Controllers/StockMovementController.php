<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $movements = StockMovement::with('product')
            ->when($search, function ($q) use ($search) {
                $q->whereHas('product', fn($p) => $p->where('name', 'like', "%{$search}%"));
            })
            ->latest()->paginate(20)->withQueryString();
        return view('stock-movements.index', compact('movements', 'search'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('stock-movements.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:IN,OUT',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        
        if ($validated['type'] === 'OUT' && $product->quantity < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Not enough stock! Only ' . $product->quantity . ' left for ' . $product->name])->withInput();
        }

       
        if ($validated['type'] === 'IN') {
            $product->quantity += $validated['quantity'];
        } else {
            $product->quantity -= $validated['quantity'];
        }
        $product->save();

        $validated['user_id'] = auth()->id() ?? 1;
        StockMovement::create($validated);

        return redirect()->route('stock-movements.index')->with('success', 'Stock movement recorded!');
    }

    
    public function show($id)
    {
        $stockMovement = StockMovement::with(['product', 'user'])->findOrFail($id);
        $movement = $stockMovement; // para kung $movement yung gamit ng view mo, gagana pa rin
        return view('stock-movements.show', compact('stockMovement', 'movement'));
    }

    public function destroy($id)
    {
        $stockMovement = StockMovement::findOrFail($id);
        $product = $stockMovement->product;

       
        if ($product) {
            if ($stockMovement->type === 'IN') {
                $product->quantity -= $stockMovement->quantity;
            } else {
                $product->quantity += $stockMovement->quantity;
            }
            $product->quantity = max(0, $product->quantity);
            $product->save();
        }

        $stockMovement->delete();
        return redirect()->route('stock-movements.index')->with('success', 'Movement deleted and stock restored!');
    }
}