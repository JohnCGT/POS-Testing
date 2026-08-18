<?php

namespace App\Http\Controllers;

use App\Models\Sale;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::where('user_id', auth()->id())->latest()->get();
        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale)
    {
        abort_unless($sale->user_id === auth()->id(), 403);
        $sale->load('items');

        return view('sales.show', compact('sale'));
    }
}