@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3>Welcome, {{ $user->name }} 👋</h3>
            <a href="{{ route('pos.index') }}" class="btn btn-warning fw-bold mt-2">Start Taking Orders</a>
        </div>
    </div>
@endsection