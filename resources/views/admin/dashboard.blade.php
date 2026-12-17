<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodieHub Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #ffffff;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #212529;
        }

        .dashboard-container {
            max-width: 1250px;
        }

        .dashboard-heading {
            font-size: 28px;
            font-weight: 600;
        }

        .summary-badge {
            font-size: 14px;
            padding: 7px 12px;
        }

        .section-heading {
            font-size: 21px;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .table {
            font-size: 14px;
        }

        .table thead th {
            background: #212529;
            color: white;
            white-space: nowrap;
            padding: 12px 8px;
        }

        .table td {
            vertical-align: middle;
            padding: 9px 8px;
        }

        .food-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .food-name {
            font-weight: 600;
        }

        .food-price {
            font-size: 14px;
            margin-top: 4px;
        }

        .add-food-box {
            border: 1px solid #dee2e6;
            border-radius: 7px;
            padding: 15px;
        }

        .add-food-box .form-control,
        .add-food-box .form-select {
            font-size: 14px;
        }

        .edit-input {
            font-size: 13px;
            min-width: 90px;
        }

        .edit-name {
            width: 150px;
        }

        .edit-price {
            width: 95px;
        }

        .edit-image {
            width: 190px;
        }

        .edit-cuisine {
            width: 160px;
        }

        .edit-description {
            min-width: 220px;
            flex: 1;
        }

        .save-btn {
            background: #ffc107;
            border: none;
            color: #212529;
        }

        .save-btn:hover {
            background: #e0a800;
        }

        .food-badge {
            font-size: 11px;
        }

        .orders-section {
            margin-bottom: 60px;
        }

        .menu-section {
            margin-top: 25px;
        }

        @media (max-width: 768px) {
            .dashboard-heading {
                font-size: 23px;
            }

            .edit-input {
                width: 100%;
            }
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-dark py-2">

        <div class="container dashboard-container">

            <a href="{{ route('home') }}"
               class="navbar-brand fw-bold">
                FoodieHub Admin
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="btn btn-outline-light btn-sm">
                    Logout
                </button>
            </form>

        </div>

    </nav>


    <div class="container dashboard-container py-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <h2 class="dashboard-heading mb-2">
                Dashboard Overview
            </h2>

            <div class="d-flex gap-2">

                <span class="badge bg-primary summary-badge">
                    Total Orders: {{ $totalOrders }}
                </span>

                <span class="badge bg-success summary-badge">
                    Revenue: ₹{{ number_format($totalRevenue, 2) }}
                </span>

            </div>

        </div>


        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif


        @if($errors->any())

            <div class="alert alert-danger">

                <strong>Please correct the following errors:</strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <div class="add-food-box mb-4">

            <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-2 align-items-end">

                <div class="col-md-3">
                    <label class="form-label mb-1">From Date</label>
                    <input type="date"
                           name="from_date"
                           class="form-control form-control-sm"
                           value="{{ $fromDate ?? '' }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label mb-1">To Date</label>
                    <input type="date"
                           name="to_date"
                           class="form-control form-control-sm"
                           value="{{ $toDate ?? '' }}">
                </div>

                <div class="col-md-6 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-dark btn-sm">
                        Filter Orders
                    </button>

                    <a href="{{ route('admin.dashboard', ['from_date' => now()->toDateString(), 'to_date' => now()->toDateString()]) }}"
                       class="btn btn-outline-primary btn-sm">
                        Today
                    </a>

                    <a href="{{ route('admin.dashboard', ['from_date' => now()->subDays(6)->toDateString(), 'to_date' => now()->toDateString()]) }}"
                       class="btn btn-outline-secondary btn-sm">
                        Last 7 Days
                    </a>

                    @if(!empty($fromDate) || !empty($toDate))
                        <a href="{{ route('admin.dashboard') }}"
                           class="btn btn-outline-danger btn-sm">
                            Reset
                        </a>
                    @endif
                </div>

            </form>

        </div>


        <div class="orders-section">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">

                <h4 class="section-heading mb-0">
                    Recent Customer Orders
                </h4>

                @if(!empty($fromDate) || !empty($toDate))
                    <span class="text-muted small">
                        Showing: {{ $fromDate ?: 'Start' }} to {{ $toDate ?: 'Present' }}
                    </span>
                @endif

            </div>

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>

                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Mobile</th>
                            <th>Address</th>
                            <th>Ordered Items</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <td>
                                    #{{ $order->id }}
                                </td>


                                <td>
                                    {{ $order->name ?? $order->customer_name ?? 'Customer' }}
                                </td>


                                <td>
                                    {{ $order->mobile ?? $order->phone ?? '-' }}
                                </td>


                                <td>
                                    {{ $order->address ?? '-' }}
                                </td>


                                <td>

                                    @if($order->items && $order->items->count())

                                        <ul class="mb-0 ps-3">

                                            @foreach($order->items as $item)

                                                <li>
                                                    {{ $item->food->name ?? $item->name ?? 'Food item' }}
                                                    × {{ $item->quantity }}

                                                    (₹{{ number_format($item->price * $item->quantity, 2) }})
                                                </li>

                                            @endforeach

                                        </ul>

                                    @else

                                        <span class="text-muted">
                                            No items
                                        </span>

                                    @endif

                                </td>


                                <td>
                                    ₹{{ number_format($order->total, 2) }}
                                </td>


                                <td>
                                    {{ $order->created_at ? $order->created_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') : '-' }}
                                </td>



                                <td>

                                    <form action="{{ route('admin.orders.status', $order->id) }}"
                                          method="POST"
                                          class="d-flex gap-1">

                                        @csrf

                                        <select name="status"
                                                class="form-select form-select-sm">

                                            @foreach(['Pending', 'Confirmed', 'Preparing', 'Delivered', 'Cancelled'] as $status)

                                                <option value="{{ $status }}"
                                                    {{ $order->status == $status ? 'selected' : '' }}>

                                                    {{ $status }}

                                                </option>

                                            @endforeach

                                        </select>

                                        <button type="submit"
                                                class="btn btn-primary btn-sm">
                                            Update
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    No customer orders available.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        <div class="mb-4">

            <h4 class="section-heading">
                Add New Food Item
            </h4>

            <div class="add-food-box">

                <form action="{{ route('admin.foods.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="row g-2 align-items-center">

                        <div class="col-lg-2 col-md-6">

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   placeholder="Dish Name"
                                   value="{{ old('name') }}"
                                   required>

                        </div>


                        <div class="col-lg-2 col-md-6">

                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   placeholder="Price (₹)"
                                   min="1"
                                   step="0.01"
                                   value="{{ old('price') }}"
                                   required>

                        </div>


                        <div class="col-lg-2 col-md-6">

                            <select name="cuisine"
                                    class="form-select"
                                    required>

                                <option value="">Select Cuisine</option>

                                <option value="south-indian">
                                    South Indian
                                </option>

                                <option value="non-veg">
                                    Non-Veg
                                </option>

                                <option value="rice-meals">
                                    Rice & Meals
                                </option>

                            </select>

                        </div>


                        <div class="col-lg-2 col-md-6">

                            <input type="file"
                                   name="image"
                                   class="form-control"
                                   accept="image/*"
                                   required>

                        </div>


                        <div class="col-lg-2 col-md-6">

                            <input type="text"
                                   name="description"
                                   class="form-control"
                                   placeholder="Description">

                        </div>


                        <div class="col-lg-2 col-md-6">

                            <button type="submit"
                                    class="btn btn-success w-100">
                                Add Dish
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>



        <div class="menu-section">

            <h4 class="section-heading">
                Manage Menu Items
            </h4>

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>

                        <tr>
                            <th style="width:110px;">Image</th>
                            <th style="width:210px;">Name</th>
                            <th>Price & Image Update</th>
                            <th style="width:110px;">Delete</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse($foods as $food)

                            @php

                                $imagePath = $food->image ?? '';

                                if (str_starts_with($imagePath, 'images/')) {

                                    $imageUrl = asset($imagePath);

                                } elseif (
                                    $imagePath &&
                                    file_exists(public_path('images/foods/' . $imagePath))
                                ) {

                                    $imageUrl = asset('images/foods/' . $imagePath);

                                } elseif ($imagePath) {

                                    $imageUrl = asset('storage/' . $imagePath);

                                } else {

                                    $imageUrl = '';

                                }

                            @endphp


                            <tr>

                                <td class="text-center">

                                    @if($imageUrl)

                                        <img src="{{ $imageUrl }}"
                                             alt="{{ $food->name }}"
                                             class="food-image"
                                             onerror="this.style.display='none';">

                                    @else

                                        <span class="text-muted small">
                                            No image
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    <div class="food-name">
                                        {{ $food->name }}
                                    </div>

                                    <div class="food-price">
                                        ₹{{ number_format($food->price, 2) }}
                                    </div>

                                    <span class="badge bg-secondary food-badge mt-1">
                                        {{ $food->cuisine }}
                                    </span>

                                </td>


                                <td>

                                    <form action="{{ route('admin.foods.update', $food->id) }}"
                                          method="POST"
                                          enctype="multipart/form-data">

                                        @csrf
                                        @method('PUT')


                                        <div class="d-flex flex-wrap gap-2 align-items-center">

                                            <input type="text"
                                                   name="name"
                                                   class="form-control form-control-sm edit-input edit-name"
                                                   value="{{ $food->name }}"
                                                   placeholder="Dish Name"
                                                   required>


                                            <input type="number"
                                                   name="price"
                                                   class="form-control form-control-sm edit-input edit-price"
                                                   value="{{ $food->price }}"
                                                   min="1"
                                                   step="0.01"
                                                   placeholder="Price"
                                                   required>


                                            <input type="file"
                                                   name="image"
                                                   class="form-control form-control-sm edit-input edit-image"
                                                   accept="image/*">


                                            <button type="submit"
                                                    class="btn btn-warning btn-sm save-btn">
                                                Save
                                            </button>

                                        </div>


                                        <div class="d-flex flex-wrap gap-2 mt-2">

                                            <select name="cuisine"
                                                    class="form-select form-select-sm edit-cuisine"
                                                    required>

                                                <option value="south-indian"
                                                    {{ $food->cuisine == 'south-indian' ? 'selected' : '' }}>
                                                    South Indian
                                                </option>

                                                <option value="non-veg"
                                                    {{ $food->cuisine == 'non-veg' ? 'selected' : '' }}>
                                                    Non-Veg
                                                </option>

                                                <option value="rice-meals"
                                                    {{ $food->cuisine == 'rice-meals' ? 'selected' : '' }}>
                                                    Rice & Meals
                                                </option>

                                            </select>


                                            <input type="text"
                                                   name="description"
                                                   class="form-control form-control-sm edit-description"
                                                   value="{{ $food->description }}"
                                                   placeholder="Food Description">

                                        </div>

                                    </form>

                                </td>


                                <td class="text-center">

                                    <form action="{{ route('admin.foods.destroy', $food->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this food item?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>


                        @empty

                            <tr>

                                <td colspan="4"
                                    class="text-center text-muted py-4">

                                    No food items available.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
