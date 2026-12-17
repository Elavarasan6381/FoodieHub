<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/views/css/style.css', 'resources/views/js/script.js'])

    <style>
        .profile-dropdown-wrap {
            position: relative;
            display: inline-block;
        }
        .profile-icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ffc107;
            color: #212529;
            border: 2px solid #ffc107;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .profile-icon-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.3);
        }
        .profile-hover-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 320px;
            background: #ffffff;
            color: #212529;
            border-radius: 14px;
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.2);
            border: 1px solid #e9ecef;
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s;
            z-index: 1050;
            overflow: hidden;
        }
        .profile-hover-menu::before {
            content: "";
            position: absolute;
            top: -12px;
            left: 0;
            right: 0;
            height: 12px;
        }
        .profile-dropdown-wrap:hover .profile-hover-menu,
        .profile-dropdown-wrap:focus-within .profile-hover-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .profile-order-list {
            max-height: 220px;
            overflow-y: auto;
        }
        .profile-order-item {
            padding: 10px 16px;
            border-bottom: 1px solid #f1f3f5;
            font-size: 13px;
        }
        .profile-order-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <img src="{{ asset('images/foodiehub-logo.png') }}"
                 alt="FoodieHub Logo"
                 class="navbar-logo">
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('menu') }}">Menu</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cart') }}">
                        My Cart
                        <span id="cart-count" class="badge bg-warning text-dark">0</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                </li>

                <li class="nav-item ms-lg-3">

                    @if(Auth::check())
                        @php
                            $userOrders = \App\Models\Order::with('items')
                                ->where('user_id', Auth::id())
                                ->latest()
                                ->take(5)
                                ->get();
                        @endphp

                        <div class="profile-dropdown-wrap">
                            <button type="button" class="profile-icon-btn" aria-label="User Profile">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
                                </svg>
                            </button>

                            <div class="profile-hover-menu">
                                <div class="p-3 bg-dark text-white">
                                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                                    <div class="small text-warning text-truncate">{{ Auth::user()->email }}</div>
                                </div>

                                <div class="px-3 py-2 bg-light border-bottom d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold small text-uppercase text-muted">Order History</span>
                                    <a href="{{ route('orders.history') }}" class="small text-decoration-none fw-semibold">View All</a>
                                </div>

                                <div class="profile-order-list">
                                    @forelse($userOrders as $order)
                                        <div class="profile-order-item">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="fw-bold">Order #{{ $order->id }}</span>
                                                <span class="badge {{ $order->status === 'Delivered' ? 'bg-success' : ($order->status === 'Cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                                    {{ $order->status }}
                                                </span>
                                            </div>
                                            <div class="text-muted small mb-1">
                                                {{ $order->created_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                                            </div>
                                            <div class="text-truncate text-dark">
                                                {{ $order->items->map(fn($item) => ($item->food->name ?? $item->name) . ' ×' . $item->quantity)->join(', ') }}
                                            </div>
                                            <div class="fw-semibold text-success mt-1">
                                                ₹{{ number_format($order->total, 2) }}
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-3 text-center text-muted small">
                                            No orders placed yet.
                                        </div>
                                    @endforelse
                                </div>

                                <div class="p-2 border-top bg-light">
                                    <form action="{{ route('customer.logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm w-100 fw-semibold">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @else

                        <a class="btn btn-warning"
                           href="{{ route('login') }}">
                            Login
                        </a>

                    @endif

                </li>

            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="bg-dark text-white mt-5 py-4">

    <div class="container">

        <div class="row">

            <div class="col-md-4">
                <h4>
                    <img src="{{ asset('images/foodiehub-logo.png') }}"
                         alt="FoodieHub Logo"
                         class="footer-logo">
                </h4>

                <p>Good food, good mood. Order your favourite meals with us.</p>
            </div>

            <div class="col-md-4">
                <h5>Quick Links</h5>

                <p><a href="{{ route('home') }}" class="footer-link">Home</a></p>
                <p><a href="{{ route('menu') }}" class="footer-link">Menu</a></p>
                <p><a href="{{ route('about') }}" class="footer-link">About</a></p>
                <p><a href="{{ route('contact') }}" class="footer-link">Contact</a></p>
            </div>

            <div class="col-md-4">
                <h5>Contact Us</h5>
                <p>Coimbatore, Tamil Nadu</p>
                <p>Email: foodiehub@example.com</p>
            </div>

        </div>

        <hr>

        <p class="text-center mb-0">
            © 2026 FoodieHub. All Rights Reserved.
        </p>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
