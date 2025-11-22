<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adamside LM - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Roboto', sans-serif; background: #f4f6f9; margin: 0; }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, #03a9fc, #0288d1);
            color: white;
            padding: 30px 20px;
            box-shadow: 5px 0 15px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        .logo { font-size: 1.8rem; font-weight: 700; text-align: center; margin-bottom: 50px; }
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 15px 20px;
            border-radius: 10px;
            margin: 8px 0;
            transition: 0.3s;
            font-weight: 500;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateX(10px);
        }
        .main-content {
            margin-left: 280px;
            padding: 40px;
            min-height: 100vh;
        }
        .card { transition: 0.3s; border: none; border-radius: 15px; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(3,169,252,0.2)!important; }
    </style>
</head>
<body>

    <!-- Fixed Sidebar -->
    <div class="sidebar">
        <div class="logo">Adamside LM</div>
        <nav>
            <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('student.videos') }}" class="nav-link {{ request()->routeIs('student.videos') ? 'active' : '' }}">
                Learning Videos
            </a>
            <a href="{{ route('student.materials') }}" class="nav-link {{ request()->routeIs('student.materials') ? 'active' : '' }}">
                PDF Materials
            </a>
            <hr style="border-color: rgba(255,255,255,0.3); margin: 30px 0;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link" style="background:none;border:none;width:100%;text-align:left;">
                    Logout
                </button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>