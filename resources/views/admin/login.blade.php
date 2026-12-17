<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodieHub | Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 38px;
            border-radius: 16px;
            box-shadow: 0 8px 35px rgba(0,0,0,0.08);
        }

        .logo {
            color: #e23744;
            font-size: 28px;
            font-weight: bold;
        }

        .admin-icon {
            width: 65px;
            height: 65px;
            background: #fff0ed;
            color: #e23744;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 20px auto;
        }

        .form-control {
            padding: 12px;
            border-radius: 9px;
        }

        .form-control:focus {
            border-color: #fc8019;
            box-shadow: 0 0 0 0.2rem rgba(252,128,25,.15);
        }

        .login-btn {
            background: linear-gradient(135deg, #e23744, #fc8019);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 9px;
            font-weight: bold;
            transition: .2s;
        }

        .login-btn:hover {
            color: white;
            transform: translateY(-2px);
            opacity: .92;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center">

        <div class="logo">FoodieHub.</div>

        <div class="admin-icon">♙</div>

        <h4 class="fw-bold">Admin Login</h4>

        <p class="text-muted small">
            Sign in to manage your restaurant
        </p>

    </div>

    @if ($errors->any())
        <div class="alert alert-danger small py-2">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.login.post') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold small">Admin Email</label>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter admin email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold small">Password</label>

            <div class="input-group">
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    placeholder="Enter password"
                    required
                >

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    onclick="togglePassword()">
                    Show
                </button>
            </div>
        </div>

        <button type="submit" class="btn login-btn w-100">
            Login to Dashboard →
        </button>

    </form>

    <div class="text-center mt-4">
        <a href="{{ route('home') }}"
           class="text-decoration-none text-muted small">
            ← Back to FoodieHub
        </a>
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');

        password.type =
            password.type === 'password' ? 'text' : 'password';
    }
</script>

</body>
</html>