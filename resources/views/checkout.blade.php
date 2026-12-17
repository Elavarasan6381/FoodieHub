<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieHub - Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/views/css/style.css', 'resources/views/js/script.js'])
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="/" class="navbar-brand">FoodieHub</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card p-4">

                <h2 class="text-center mb-4">Checkout</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h5 class="mb-3">
                    Total Amount: ₹<span id="checkout-total">0</span>
                </h5>

                <form id="checkout-form" action="{{ route('order.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="cart_items" id="cart-items-input">

                    <div class="mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text" id="customer-name" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input
                            type="tel"
                            id="customer-mobile"
                            name="phone"
                            class="form-control"
                            pattern="[0-9]{10}"
                            maxlength="10"
                            value="{{ old('phone') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Delivery Address</label>
                        <textarea id="customer-address" name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Place Order
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>