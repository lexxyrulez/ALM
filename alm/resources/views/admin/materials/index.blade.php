<!DOCTYPE html>
<html>
<head>
    <title>Manage PDFs - Adamside LM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: #f0f4f8; font-family: 'Roboto', sans-serif; }
        .pdf-card {
            transition: 0.3s;
            border: none;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .pdf-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(211,47,47,0.25) !important;
        }
        .card-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .type-badge {
            background: #fff3e0;
            color: #ef6c00;
            font-size: 0.75rem;
            padding: 4px 12px;
            border-radius: 20px;
        }
        .grade-badge {
            background: #e3f2fd;
            color: #1976d2;
            font-size: 0.75rem;
            padding: 4px 12px;
            border-radius: 20px;
        }
        .btn-open {
            background: #d32f2f;
            color: white;
            font-weight: 500;
        }
        .btn-open:hover { background: #b71c1c; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color:#d32f2f; margin:0; font-weight:700;">
                All PDF Materials ({{ $materials->count() }})
            </h2>
            <a href="{{ route('admin.materials.create') }}" class="btn btn-success btn-lg shadow">
                Upload PDF
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($materials->count() == 0)
            <div class="text-center py-5">
                <i class="fas fa-file-pdf fa-5x text-muted mb-4"></i>
                <p class="fs-4 text-muted">No PDF materials yet. <a href="{{ route('admin.materials.create') }}" class="text-danger">Upload your first one!</a></p>
            </div>
        @else
            <!-- 6 PDFs Per Row -->
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-4">
                @foreach($materials as $material)
                <div class="col">
                    <div class="card pdf-card h-100">
                        <div class="card-body p-4 text-center d-flex flex-column">
                            <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                            <h6 class="card-title">{{ Str::limit($material->title, 45) }}</h6>
                            
                            <div class="mb-3">
                                <span class="type-badge me-2">{{ ucfirst($material->type) }}</span>
                                @if($material->grade)
                                    <span class="grade-badge">{{ $material->grade }}</span>
                                @endif
                            </div>

                            <div class="mt-auto">
                                <a href="{{ Storage::url($material->file_path) }}" 
                                   target="_blank" 
                                   class="btn btn-open btn-sm w-100 mb-2">
                                    Open PDF
                                </a>
                                
                                <form action="{{ route('admin.materials.destroy', $material) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100"
                                            onclick="return confirm('Delete this PDF permanently?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        <div class="text-center mt-5">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary px-5">
                Back to Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>