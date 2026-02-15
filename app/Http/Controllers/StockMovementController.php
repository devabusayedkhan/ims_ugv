<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('product')->latest('moved_at')->paginate(30);
        return view('stock.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('stock.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required','exists:products,id'],
            'type' => ['required','in:IN,OUT,ADJUST'],
            'quantity' => ['required','integer','min:1'],
            'note' => ['nullable','string','max:255'],
            'moved_at' => ['nullable','date'],
        ]);

        $data['moved_at'] = $data['moved_at'] ?? now();
        $data['user_id'] = $request->user()->id;

        return DB::transaction(function () use ($data) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            $delta = match ($data['type']) {
                'IN' => $data['quantity'],
                'OUT' => -$data['quantity'],
                'ADJUST' => $data['quantity'], // interpret as + by default
            };

            if ($data['type'] === 'OUT' && $product->current_stock < $data['quantity']) {
                return back()->withErrors(['quantity' => 'Not enough stock'])->withInput();
            }

            $product->current_stock += $delta;
            if ($product->current_stock < 0) $product->current_stock = 0;
            $product->save();

            StockMovement::create([
                ...$data,
                'quantity' => $data['quantity'],
            ]);

            return redirect()->route('stock.index')->with('success', 'Stock updated');
        });
    }
}
