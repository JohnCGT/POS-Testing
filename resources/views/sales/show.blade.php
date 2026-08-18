@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center">
    <div class="bg-white p-4 shadow-sm" style="max-width:400px; width:100%; font-family: monospace;">
        <h4 class="text-center">🍔 FastPOS Receipt</h4>
        <p class="text-center text-muted mb-3">Order #{{ $sale->id }}<br>{{ $sale->created_at->format('M d, Y h:i A') }}</p>
        <hr>
        @foreach ($sale->items as $item)
            <div class="d-flex justify-content-between">
                <span>{{ $item->product_name }} x{{ $item->quantity }}</span>
                <span>₱{{ number_format($item->price * $item->quantity, 2) }}</span>
            </div>
        @endforeach
        <hr>
        <div class="d-flex justify-content-between fw-bold">
            <span>TOTAL</span>
            <span>₱{{ number_format($sale->total, 2) }}</span>
        </div>
        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary w-100 mt-3">Back to Sales</a>
    </div>
</div>
@endsection