
@extends('layouts.app')

@section('content')

<!-- TODAY'S SPECIAL -->
<section class="today-special">
    <div class="special-overlay"></div>

    <div class="container special-content">
        <div class="row align-items-center">

            <div class="col-md-6 special-text">
                <span class="special-tag">🔥 TODAY'S SPECIAL</span>

                <h1>Delicious Chicken Biryani</h1>

                <p>
                    Experience the authentic taste of freshly prepared
                    Chicken Biryani with aromatic spices.
                </p>

                <h2>₹140 <small>Only</small></h2>

                <div class="special-actions">
                    <input type="number"
                           id="quantity-8"
                           value="1"
                           min="1"
                           max="20">

                    <button class="btn special-order order-now"
                            data-id="8"
                            data-name="Chicken Biryani"
                            data-price="140"
                            data-image="{{ asset('images/foods/biryani.jpg') }}">
                        Order Now →
                    </button>
                </div>

                <p class="special-note">
                    Freshly prepared. Deliciously served.
                </p>
            </div>

            <div class="col-md-6 special-image">
                <img src="{{ asset('images/foods/biryani.jpg') }}"
                     alt="Chicken Biryani">
            </div>

        </div>
    </div>
</section>


<!-- ADD MORE DISHES -->
<section class="container py-5">

    <div class="text-center mb-4">
        <span class="section-label">MORE TO EXPLORE</span>
        <h2>Add More Dishes to Your Order</h2>
        <p>Don't stop with one favourite. Explore our delicious menu!</p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="home-food-card">
                <img src="{{ asset('images/foods/dosa.jpg') }}" alt="Dosa">
                <div class="p-3">
                    <h5>Masala Dosa</h5>
                    <p>₹60</p>
                    <a href="/menu#south-indian" class="btn btn-dark w-100">
                        Explore Dishes
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="home-food-card">
                <img src="{{ asset('images/foods/chicken65.jpg') }}" alt="Chicken 65">
                <div class="p-3">
                    <h5>Chicken 65</h5>
                    <p>₹100</p>
                    <a href="/menu#non-veg" class="btn btn-dark w-100">
                        Explore Dishes
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="home-food-card">
                <img src="{{ asset('images/foods/meals.jpg') }}" alt="Veg Meals">
                <div class="p-3">
                    <h5>Veg Meals</h5>
                    <p>₹100</p>
                    <a href="/menu#rice-meals" class="btn btn-dark w-100">
                        Explore Dishes
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center mt-4">
        <a href="/menu" class="btn btn-warning btn-lg">
            Explore Full Menu →
        </a>
    </div>

</section>


<!-- CUISINES -->
<section class="cuisine-section py-5">

    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">OUR MENU</span>
            <h2>Explore Our Cuisines</h2>
        </div>

        <div class="row g-4 text-center">

            <div class="col-md-4">
                <a href="/menu#south-indian" class="cuisine-card">
                    <div>🥞</div>
                    <h4>South Indian</h4>
                    <p>Dosa, Idli, Pongal and more</p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="/menu#non-veg" class="cuisine-card">
                    <div>🍗</div>
                    <h4>Non-Veg</h4>
                    <p>Biryani, Chicken and Egg dishes</p>
                </a>
            </div>

            <div class="col-md-4">
                <a href="/menu#rice-meals" class="cuisine-card">
                    <div>🍚</div>
                    <h4>Rice & Meals</h4>
                    <p>Rice varieties and traditional meals</p>
                </a>
            </div>

        </div>

    </div>
</section>


<!-- WHY CHOOSE US -->
<section class="container py-5">

    <div class="text-center mb-5">
        <h2>Why Choose FoodieHub?</h2>
    </div>

    <div class="row text-center">

        <div class="col-md-4">
            <h1>🍽️</h1>
            <h5>Fresh Food</h5>
            <p>Freshly prepared delicious dishes.</p>
        </div>

        <div class="col-md-4">
            <h1>⚡</h1>
            <h5>Quick Ordering</h5>
            <p>Easy and convenient food ordering.</p>
        </div>

        <div class="col-md-4">
            <h1>💰</h1>
            <h5>Affordable Prices</h5>
            <p>Delicious food at reasonable prices.</p>
        </div>

    </div>

</section>


<!-- REVIEWS -->
<section class="review-section py-5">

    <div class="container text-center">
        <h2>What Our Customers Say</h2>

        <div class="row mt-4">

            <div class="col-md-4">
                <h4>⭐⭐⭐⭐⭐</h4>
                <p>"Amazing biryani and great taste!"</p>
            </div>

            <div class="col-md-4">
                <h4>⭐⭐⭐⭐⭐</h4>
                <p>"Easy ordering experience."</p>
            </div>

            <div class="col-md-4">
                <h4>⭐⭐⭐⭐⭐</h4>
                <p>"Loved the food quality!"</p>
            </div>

        </div>
    </div>

</section>

@endsection
