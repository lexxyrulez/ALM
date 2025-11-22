<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register as Admin - Adamside LM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #03a9fc, #0288d1); font-family: 'Roboto', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { width: 100%; max-width: 450px; border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); }
        .btn-primary { background: #0288d1; border: none; padding: 12px; font-size: 1.2em; }
        .btn-primary:hover { background: #026ca0; }
        h3 { color: #03a9fc; }
    </style>
</head>
<body>
    <div class="card p-5">
        <div class="text-center mb-4">
            <h3>Admin Registration</h3>
            <p class="text-muted">Create your admin account</p>
        </div>

        <form action="{{ route('admin.register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="name" class="form-control form-control-lg" placeholder="Full Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control form-control-lg" placeholder="Email Address" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password_confirmation" class="form-control form-control-lg" placeholder="Confirm Password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Create Admin Account</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="text-muted">← Back to Login</a>
        </div>
    </div>
</body>
</html>