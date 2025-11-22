<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Adamside LM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f0f4f8; font-family: 'Roboto', sans-serif; }
        .card { transition: 0.3s; border: none; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.2)!important; }
        .btn-logout { background: #dc3545; }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="text-center mb-5" style="color:#03a9fc; font-weight:700;">Admin Dashboard</h1>
        
        <div class="row g-5">
            <div class="col-md-6">
                <a href="{{ route('admin.videos.index') }}" class="text-decoration-none">
                    <div class="card text-center p-5 bg-white shadow">
                        <i class="fas fa-video fa-3x text-primary mb-3"></i>
                        <h3 class="text-primary">Manage Videos</h3>
                        <p class="text-muted">Add, view & delete YouTube videos</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('admin.materials.index') }}" class="text-decoration-none">
                    <div class="card text-center p-5 bg-white shadow">
                        <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
                        <h3 class="text-primary">Manage PDFs</h3>
                        <p class="text-muted">Upload worksheets & notes</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="btn btn-logout text-white px-5 py-3">
                Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html>