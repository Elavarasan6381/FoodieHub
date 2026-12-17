@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="form-box mx-auto" style="max-width:500px;">

        <h2 class="text-center mb-4">Create Your FoodieHub Account</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p class="mb-1">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('customer.register.post') }}" method="POST">
            @csrf

            <label>Full Name</label>
            <input type="text" name="name" class="form-control mb-3"
                   value="{{ old('name') }}" required>

            <label>Email Address</label>
            <input type="email" name="email" class="form-control mb-3"
                   value="{{ old('email') }}" required>

            <label>Mobile Number</label>
            <input type="tel" name="mobile" class="form-control mb-3"
                   pattern="[0-9]{10}" maxlength="10"
                   value="{{ old('mobile') }}" required>

            <label>Password</label>
            <input type="password" name="password"
                   class="form-control mb-3" minlength="8" required>

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation"
                   class="form-control mb-3" required>

            <button type="submit" class="btn btn-warning w-100">
                Register
            </button>

        </form>

        <p class="text-center mt-3">
            Already registered?
            <a href="{{ route('login') }}">Login here</a>
        </p>

    </div>

</div>

@endsection