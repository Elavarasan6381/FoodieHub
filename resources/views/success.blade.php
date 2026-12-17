<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieHub - Order Confirmed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/views/css/style.css', 'resources/views/js/script.js'])
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand">FoodieHub</a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card p-4 shadow-sm text-center">
                <h2 class="text-success mb-3">Order Placed Successfully!</h2>
                @if ($order)
                    <p class="lead">Order ID: <strong>#{{ $order->id }}</strong></p>
                    <p class="mb-1"><strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->phone }})</p>
                    <p class="mb-3"><strong>Delivery Address:</strong> {{ $order->address }}</p>
                    <p class="mb-3"><span class="badge bg-warning text-dark">Status: {{ $order->status }}</span></p>

                    <ul class="list-group text-start mb-3">
                        @foreach ($order->items as $item)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $item->name }} × {{ $item->quantity }}</span>
                                <span>₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <h4 class="mb-4">Total Amount: ₹{{ number_format($order->total, 2) }}</h4>
                @endif
                <a href="{{ route('menu') }}" class="btn btn-dark">Back to Menu</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>