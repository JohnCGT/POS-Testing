<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::where('user_id', auth()->id())
            ->where('stock', '>', 0)
            ->latest()
            ->get();

        return view('pos.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate(['cart' => ['required', 'string']]);

        $cart = json_decode($request->cart, true);

        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Cart is empty.']);
        }

        $sale = DB::transaction(function () use ($cart) {
            $total = 0;
            $items = [];

            foreach ($cart as $row) {
                $product = Product::where('user_id', auth()->id())
                    ->where('id', $row['id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $qty = (int) $row['qty'];

                if ($qty < 1 || $qty > $product->stock) {
                    abort(422, "Not enough stock for {$product->name}");
                }

                $total += $product->price * $qty;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $qty,
                    'price' => $product->price,
                ];

                $product->decrement('stock', $qty);
            }

            $sale = Sale::create([
                'user_id' => auth()->id(),
                'total' => $total,
            ]);

            $sale->items()->createMany($items);

            return $sale;
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Order completed.');
    }
}