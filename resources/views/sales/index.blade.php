@extends('layouts.app')

@section('content')
    <h3>Sales History</h3>

    <table class="table table-bordered bg-white">
        <thead>
            <tr><th>Order #</th><th>Date</th><th>Total</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td>#{{ $sale->id }}</td>
                    <td>{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                    <td>₱{{ number_format($sale->total, 2) }}</td>
                    <td><a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-secondary">View Receipt</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">No sales yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection