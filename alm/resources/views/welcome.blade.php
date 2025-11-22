<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adamside Learning Materials</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body style="margin:0;font-family:'Roboto',sans-serif;background:#f0f4f8;color:#333;">

<div style="min-height:100vh;display:flex;flex-direction:column;justify-content:space-between;">
    <header style="background:linear-gradient(90deg,#03a9fc,#0288d1);padding:60px 20px;text-align:center;">
        <div style="background:white;border-radius:50%;width:200px;height:200px;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 10px 30px rgba(0,0,0,0.3);">
            <img src="{{ asset('assets/images/Logo.png') }}" alt="Logo" style="width:140px;height:140px;" class="bounce">
        </div>
        <h1 style="color:#fff;font-size:3.5em;margin:20px 0;">Adamside Learning Materials</h1>
        <p style="color:#e0f7ff;font-size:1.5em;">Empowering Education Through Video & PDF Content</p>
    </header>

    <main style="padding:50px 20px;display:flex;justify-content:center;">
        <div style="background:#fff;padding:50px;border-radius:25px;box-shadow:0 15px 40px rgba(0,0,0,0.2);width:100%;max-width:500px;">
            <h2 style="text-align:center;color:#03a9fc;font-size:2.5em;margin-bottom:30px;">Welcome Back</h2>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <input type="email" name="email" placeholder="Email" required style="width:100%;padding:16px;margin:12px 0;border:3px solid #03a9fc;border-radius:12px;font-size:1.1em;">
                <input type="password" name="password" placeholder="Password" required style="width:100%;padding:16px;margin:12px 0;border:3px solid #03a9fc;border-radius:12px;font-size:1.1em;">
                <button type="submit" style="width:100%;padding:16px;background:#03a9fc;color:#fff;border:none;border-radius:12px;font-size:1.3em;cursor:pointer;margin-top:15px;">Login</button>
            </form>
            <p style="text-align:center;margin-top:25px;font-size:1.2em;">
                New here? <a href="{{ route('register') }}" style="color:#03a9fc;font-weight:bold;">Register as Student</a>
            </p>
        </div>
    </main>

    <footer style="background:#0288d1;color:#fff;padding:25px;text-align:center;">
        © 2025 Adamside Learning Materials. All Rights Reserved.
    </footer>
</div>

<style>
@keyframes bounce{0%,20%,50%,80%,100%{transform:translateY(0)}40%{transform:translateY(-25px)}60%{transform:translateY(-12px)}}
.bounce{animation:bounce 2s infinite}
</style>
</body>
</html>