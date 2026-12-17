@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold">Our Food Menu</h2>
        <p class="text-muted">Explore our delicious food collections</p>
    </div>


    <!-- CUISINE FILTER BUTTONS -->

    <div class="d-flex justify-content-center flex-wrap gap-2 mb-5">

        <a href="#south-indian" class="btn btn-outline-dark">
            South Indian
        </a>

        <a href="#non-veg" class="btn btn-outline-dark">
            Non-Veg
        </a>

        <a href="#rice-meals" class="btn btn-outline-dark">
            Rice & Meals
        </a>

    </div>


    @php

        $categoryNames = [
            'south-indian' => 'South Indian',
            'non-veg' => 'Non-Veg',
            'rice-meals' => 'Rice & Meals'
        ];

        $categoryDescriptions = [
            'south-indian' => 'Traditional South Indian favourites',
            'non-veg' => 'Delicious non-vegetarian specialities',
            'rice-meals' => 'Rice varieties and complete meals'
        ];

    @endphp


    <!-- DISPLAY EACH CUISINE -->

    @foreach($categoryNames as $categoryKey => $categoryName)

        <section id="{{ $categoryKey }}" class="mb-5 pt-3">

            <div class="mb-4">

                <h3 class="fw-bold">
                    {{ $categoryName }}
                </h3>

                <p class="text-muted">
                    {{ $categoryDescriptions[$categoryKey] }}
                </p>

                <hr>

            </div>


            <div class="row g-4">

                @forelse($categories[$categoryKey] ?? [] as $food)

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


                    <div class="col-lg-4 col-md-6">

                        <div class="card h-100 shadow-sm food-card">

                            <!-- FOOD IMAGE -->

                            @if($imageUrl)

                                <img src="{{ $imageUrl }}"
                                     class="card-img-top"
                                     alt="{{ $food->name }}"
                                     style="height:220px; object-fit:cover;"
                                     onerror="this.onerror=null; this.src='{{ asset('images/food-placeholder.png') }}';">

                            @else

                                <div class="bg-light d-flex align-items-center justify-content-center"
                                     style="height:220px;">
                                    <span class="text-muted">Image unavailable</span>
                                </div>

                            @endif


                            <!-- FOOD DETAILS -->

                            <div class="card-body text-center d-flex flex-column">

                                <h5 class="fw-bold">
                                    {{ $food->name }}
                                </h5>

                                <p class="text-muted small">
                                    {{ $food->description }}
                                </p>

                                <h5 class="text-success fw-bold">
                                    ₹{{ number_format($food->price, 2) }}
                                </h5>


                                <!-- QUANTITY -->

                                <input type="number"
                                       id="quantity-{{ $food->id }}"
                                       class="form-control mb-3 text-center"
                                       value="1"
                                       min="1"
                                       max="20">


                                <!-- ADD TO CART -->

                                <button class="btn btn-warning add-cart w-100 mb-2"
                                        data-id="{{ $food->id }}"
                                        data-name="{{ $food->name }}"
                                        data-price="{{ $food->price }}"
                                        data-image="{{ $imageUrl }}">

                                    Add to Cart

                                </button>


                                <!-- ORDER NOW -->

                                <button class="btn btn-dark order-now w-100"
                                        data-id="{{ $food->id }}"
                                        data-name="{{ $food->name }}"
                                        data-price="{{ $food->price }}"
                                        data-image="{{ $imageUrl }}">

                                    Order Now

                                </button>

                            </div>

                        </div>

                    </div>


                @empty

                    <div class="col-12">

                        <div class="alert alert-light border text-center">

                            No dishes available in this category yet.

                        </div>

                    </div>

                @endforelse

            </div>

        </section>

    @endforeach

</div>

@endsection