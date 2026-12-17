@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">My Cart & Delivery Details</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div id="cart-items"></div>
        </div>

        <div class="col-lg-5" id="cart-summary">
            <div class="card p-4 shadow-sm border-0 rounded-4">
                <h4 class="fw-bold mb-3">Order Summary</h4>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Items:</span>
                    <span class="fw-semibold" id="total-quantity">0</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <span class="fs-5 fw-bold">Total Amount:</span>
                    <span class="fs-4 fw-bold text-success">₹<span id="total">0</span></span>
                </div>

                @auth
                    <div class="bg-light rounded-3 p-3 mb-3">
                        <div class="small text-muted">Ordering as</div>
                        <div class="fw-bold">{{ auth()->user()->name }}</div>
                        <div class="small text-muted">{{ auth()->user()->email }}</div>
                    </div>

                    <form id="checkout-form" action="{{ route('order.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="customer_name" value="{{ auth()->user()->name }}">
                        <input type="hidden" name="cart_items" id="cart-items-input">

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Mobile Number</label>
                            <input
                                type="tel"
                                id="customer-mobile"
                                name="phone"
                                class="form-control"
                                pattern="[0-9]{10}"
                                maxlength="10"
                                placeholder="10-digit mobile number"
                                value="{{ old('phone', auth()->user()->mobile ?? '') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Delivery Address</label>
                            <textarea
                                id="customer-address"
                                name="address"
                                class="form-control"
                                rows="3"
                                placeholder="House/Flat No., Street, Landmark, City"
                                required>{{ old('address') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 fw-semibold">
                            Place Order →
                        </button>
                    </form>
                @else
                    <p class="text-muted small mb-3">
                        Log in or create an account in seconds to enter your delivery address and place your order.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-warning btn-lg w-100 fw-bold">
                        Login / Sign Up to Order →
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
