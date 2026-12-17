@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-1">My Order History</h2>
            <p class="text-muted mb-0">Showing orders placed by {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
        </div>
        <a href="{{ route('menu') }}" class="btn btn-warning fw-semibold">Order More Food</a>
    </div>

    @forelse($orders as $order)
        <div class="card shadow-sm border-0 rounded-4 mb-3">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center flex-wrap rounded-top-4 py-3 px-4">
                <div>
                    <span class="fw-bold me-2">Order #{{ $order->id }}</span>
                    <span class="small text-warning">
                        {{ $order->created_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                    </span>
                </div>
                <span class="badge {{ $order->status === 'Delivered' ? 'bg-success' : ($order->status === 'Cancelled' ? 'bg-danger' : 'bg-warning text-dark') }}">
                    {{ $order->status }}
                </span>
            </div>
            <div class="card-body px-4 py-3">
                <ul class="list-group list-group-flush mb-3">
                    @foreach($order->items as $item)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>{{ $item->food->name ?? $item->name }} × {{ $item->quantity }}</span>
                            <span class="fw-semibold">₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <small class="text-muted">Delivery: {{ $order->address }}</small>
                    <h5 class="mb-0 fw-bold text-success">Total: ₹{{ number_format($order->total, 2) }}</h5>
                </div>
            </div>
        </div>
    @empty
        <div class="card p-5 text-center border-0 shadow-sm rounded-4">
            <h5 class="mb-2">No orders yet</h5>
            <p class="text-muted mb-3">You haven't placed any orders with this account yet.</p>
            <div>
                <a href="{{ route('menu') }}" class="btn btn-dark">Explore Menu</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
