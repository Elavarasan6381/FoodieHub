<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FoodieHub - Continue to Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/views/css/style.css'])
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        .auth-card {
            max-width: 900px;
            width: 100%;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.1);
            background: #fff;
        }
        .auth-banner {
            background: linear-gradient(135deg, #e23744 0%, #fc8019 100%);
            color: #fff;
            padding: 3rem 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .auth-banner img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        }
        .btn-foodie {
            background: linear-gradient(135deg, #e23744, #fc8019);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            transition: transform 0.15s ease, opacity 0.2s ease;
        }
        .btn-foodie:hover {
            color: #fff;
            opacity: 0.94;
            transform: translateY(-1px);
        }
        .email-pill {
            background: #fff5f5;
            border: 1px solid #ffd6d9;
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .form-control {
            padding: 11px 14px;
            border-radius: 10px;
        }
        .form-control:focus {
            border-color: #fc8019;
            box-shadow: 0 0 0 0.2rem rgba(252, 128, 25, 0.2);
        }
        .auth-step {
            animation: fadeSlide 0.26s ease;
        }
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand fw-bold">FoodieHub</a>
        <a href="{{ route('menu') }}" class="btn btn-outline-light btn-sm">Back to Menu</a>
    </div>
</nav>

@php
    $initialStep = session('auth_mode') ?? ($errors->hasAny(['name', 'mobile', 'password_confirmation']) ? 'register' : ($errors->has('login_error') ? 'login' : ($mode === 'register' ? 'register' : 'check')));
    $prefillEmail = old('email', '');
@endphp

<div class="auth-wrapper">
    <div class="auth-card row g-0">
        <div class="col-md-5 auth-banner">
            <div>
                <span class="badge bg-white text-danger fw-semibold mb-3 px-3 py-2 rounded-pill">One-Step Checkout</span>
                <h2 class="fw-bold mb-2" id="banner-title">Craving something delicious?</h2>
                <p class="opacity-90 small" id="banner-subtitle">Enter your email to log in automatically or create a new FoodieHub account in seconds.</p>
            </div>
            <div class="my-3">
                <img src="{{ asset('images/foods/biryani.jpg') }}" alt="FoodieHub Special">
            </div>
            <div class="small opacity-75">
                ✓ Your cart items remain saved during sign-in
            </div>
        </div>

        <div class="col-md-7 p-4 p-md-5 d-flex flex-column justify-content-center">

            <div id="step-check" class="auth-step {{ $initialStep === 'check' ? '' : 'd-none' }}">
                <h4 class="fw-bold mb-1">Login or Sign Up</h4>
                <p class="text-muted small mb-4">We'll check if you already have an account with us.</p>

                <div id="check-error" class="alert alert-danger py-2 small d-none"></div>

                <form id="check-email-form">
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Email Address</label>
                        <input type="email" id="check-email-input" class="form-control" placeholder="Enter your email (e.g. you@gmail.com)" value="{{ $prefillEmail }}" required>
                    </div>

                    <button type="submit" id="check-submit-btn" class="btn btn-foodie w-100">
                        Continue
                    </button>
                </form>
            </div>

            <div id="step-login" class="auth-step {{ $initialStep === 'login' ? '' : 'd-none' }}">
                <span class="badge bg-success-subtle text-success mb-2">Account Found</span>
                <h4 class="fw-bold mb-1" id="welcome-user-title">Welcome Back!</h4>
                <p class="text-muted small mb-3">Enter your password to proceed to checkout.</p>

                <div class="email-pill mb-3">
                    <span class="fw-semibold small text-dark" id="login-email-display">{{ $prefillEmail }}</span>
                    <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none change-email-btn">Change</button>
                </div>

                @if ($errors->has('login_error'))
                    <div class="alert alert-danger py-2 small">{{ $errors->first('login_error') }}</div>
                @endif

                <form action="{{ route('customer.login.post') }}" method="POST">
                    @csrf
                    <input type="hidden" name="email" id="login-email-hidden" value="{{ $prefillEmail }}">

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="login-password" class="form-control" placeholder="Enter your password" required>
                            <button type="button" class="btn btn-outline-secondary toggle-pw" data-target="login-password">Show</button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox" name="remember" class="form-check-input" id="rememberMe" checked>
                        <label class="form-check-label small" for="rememberMe">Keep me signed in</label>
                    </div>

                    <button type="submit" class="btn btn-foodie w-100">Login & Proceed to Order</button>
                </form>
            </div>

            <div id="step-register" class="auth-step {{ $initialStep === 'register' ? '' : 'd-none' }}">
                <span class="badge bg-warning-subtle text-dark mb-2">New to FoodieHub</span>
                <h4 class="fw-bold mb-1">Complete Quick Registration</h4>
                <p class="text-muted small mb-3">No account found for this email. Set up your profile to place your order.</p>

                <div class="email-pill mb-3">
                    <span class="fw-semibold small text-dark" id="register-email-display">{{ $prefillEmail }}</span>
                    <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none change-email-btn">Change</button>
                </div>

                @if ($errors->any() && !$errors->has('login_error'))
                    <div class="alert alert-danger py-2 small">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('customer.register.post') }}" method="POST">
                    @csrf
                    <input type="hidden" name="email" id="register-email-hidden" value="{{ $prefillEmail }}">

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Full Name</label>
                            <input type="text" name="name" id="register-name" class="form-control" placeholder="Your name" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">10-Digit Mobile</label>
                            <input type="tel" name="mobile" class="form-control" pattern="[0-9]{10}" maxlength="10" placeholder="9876543210" value="{{ old('mobile') }}" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Create Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-foodie w-100">Create Account & Proceed to Order</button>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const stepCheck = document.getElementById('step-check');
    const stepLogin = document.getElementById('step-login');
    const stepRegister = document.getElementById('step-register');
    const checkForm = document.getElementById('check-email-form');
    const checkInput = document.getElementById('check-email-input');
    const checkBtn = document.getElementById('check-submit-btn');
    const checkError = document.getElementById('check-error');

    function showStep(step) {
        stepCheck.classList.add('d-none');
        stepLogin.classList.add('d-none');
        stepRegister.classList.add('d-none');
        step.classList.remove('d-none');
    }

    checkForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        const email = checkInput.value.trim();
        if (!email) return;

        checkError.classList.add('d-none');
        checkBtn.disabled = true;
        checkBtn.textContent = 'Checking account...';

        try {
            const res = await fetch("{{ route('customer.check') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ email })
            });

            const data = await res.json();

            if (!res.ok) {
                checkError.textContent = data.message || 'Please enter a valid email address.';
                checkError.classList.remove('d-none');
                return;
            }

            if (data.exists) {
                document.getElementById('welcome-user-title').textContent = 'Welcome back, ' + data.name + '!';
                document.getElementById('login-email-display').textContent = email;
                document.getElementById('login-email-hidden').value = email;
                showStep(stepLogin);
                document.getElementById('login-password').focus();
            } else {
                document.getElementById('register-email-display').textContent = email;
                document.getElementById('register-email-hidden').value = email;
                showStep(stepRegister);
                document.getElementById('register-name').focus();
            }
        } catch (err) {
            checkError.textContent = 'Network error. Please try again.';
            checkError.classList.remove('d-none');
        } finally {
            checkBtn.disabled = false;
            checkBtn.textContent = 'Continue';
        }
    });

    document.querySelectorAll('.change-email-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            showStep(stepCheck);
            checkInput.focus();
        });
    });

    document.querySelectorAll('.toggle-pw').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
            this.textContent = input.type === 'password' ? 'Show' : 'Hide';
        });
    });
});
</script>

</body>
</html>