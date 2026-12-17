@extends('layouts.app')

@section('content')

<div class="container py-5">
    <h1 class="text-center mb-4">About FoodieHub</h1>

    <div class="row align-items-center">
        <div class="col-md-6">
            <h2>Welcome to FoodieHub!</h2>
            <p>FoodieHub is an online food ordering website where customers can explore different dishes and order their favourite food.</p>
            <p>Our aim is to make food ordering simple and convenient for everyone.</p>
            <a href="/menu" class="btn btn-warning">Explore Food</a>
        </div>

        <div class="col-md-6">
            <div class="food-box text-center p-5">
                <h1>🍕 🍔 🍛</h1>
                <h3>Good Food, Good Mood!</h3>
            </div>
        </div>
    </div>
</div>

@endsection