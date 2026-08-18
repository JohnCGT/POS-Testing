@extends('layouts.app')

@section('content')
<style>
    .menu-btn {
        border: none;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        padding: 20px 10px;
        text-align: center;
        transition: transform 0.1s;
        width: 100%;
        height: 130px;
    }
    .menu-btn:hover { transform: scale(1.03); box-shadow: 0 4px 10px rgba(0,0,0,0.15); }
    .menu-btn .name { font-weight: bold; font-size: 1rem; }
    .menu-btn .price { color: #d9534f; font-weight: bold; margin-top: 6px; }
    .cart-panel { background: #212529; color: #fff; border-radius: 12px; padding: 20px; min-height: 500px; }
    .cart-item { border-bottom: 1px solid #444; padding: 8px 0; }
</style>

<div class="row">
    <div class="col-md-8">
        <h4 class="mb-3">🍟 Select Items</h4>
        <div class="row g-3">
            @forelse ($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <button type="button" class="menu-btn"
                        onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})">
                        <div class="name">{{ $product->name }}</div>
                        <div class="price">₱{{ number_format($product->price, 2) }}</div>
                        <div class="text-muted small">Stock: {{ $product->stock }}</div>
                    </button>
                </div>
            @empty
                <p class="text-muted">No items available. Add some in Manage Items.</p>
            @endforelse
        </div>
    </div>

    <div class="col-md-4">
        <div class="cart-panel">
            <h4>🧾 Current Order</h4>
            <div id="cart-body">
                <p id="cart-empty" class="text-muted">No items added yet.</p>
            </div>

            <hr>
            <h4 class="d-flex justify-content-between">
                <span>Total</span>
                <span>₱<span id="cart-total">0.00</span></span>
            </h4>

            <form method="POST" action="{{ route('pos.store') }}">
                @csrf
                <input type="hidden" name="cart" id="cart-input">
                <button type="submit" class="btn btn-warning w-100 fw-bold mt-2" id="checkout-btn" disabled>
                    Complete Order
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let cart = {};

    function addToCart(id, name, price, maxStock) {
        if (!cart[id]) cart[id] = { name, price, qty: 0, maxStock };
        if (cart[id].qty < maxStock) {
            cart[id].qty++;
        } else {
            alert('No more stock for ' + name);
        }
        renderCart();
    }

    function changeQty(id, delta) {
        cart[id].qty += delta;
        if (cart[id].qty <= 0) delete cart[id];
        renderCart();
    }

    function renderCart() {
        const body = document.getElementById('cart-body');
        const ids = Object.keys(cart);

        if (ids.length === 0) {
            body.innerHTML = '<p id="cart-empty" class="text-muted">No items added yet.</p>';
            document.getElementById('checkout-btn').disabled = true;
            document.getElementById('cart-total').textContent = '0.00';
            return;
        }

        let total = 0;
        body.innerHTML = ids.map(id => {
            const item = cart[id];
            const subtotal = item.price * item.qty;
            total += subtotal;
            return `
                <div class="cart-item d-flex justify-content-between align-items-center">
                    <div>
                        <div>${item.name}</div>
                        <small class="text-muted">₱${item.price.toFixed(2)} x ${item.qty}</small>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" class="btn btn-sm btn-outline-light" onclick="changeQty(${id}, -1)">-</button>
                        <span>${item.qty}</span>
                        <button type="button" class="btn btn-sm btn-outline-light" onclick="changeQty(${id}, 1)">+</button>
                    </div>
                </div>
            `;
        }).join('');

        document.getElementById('cart-total').textContent = total.toFixed(2);
        document.getElementById('checkout-btn').disabled = false;
    }

    document.querySelector('form[action="{{ route('pos.store') }}"]').addEventListener('submit', function () {
        const payload = Object.keys(cart).map(id => ({ id: parseInt(id), qty: cart[id].qty }));
        document.getElementById('cart-input').value = JSON.stringify(payload);
    });
</script>
@endsection