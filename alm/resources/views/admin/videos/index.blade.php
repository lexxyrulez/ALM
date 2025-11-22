<!DOCTYPE html>
<html>
<head>
    <title>Manage Videos - Adamside LM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f0f4f8; font-family: 'Roboto', sans-serif; }
        .video-card {
            transition: 0.3s;
            border: none;
            border-radius: 12px;
            overflow: hidden;
        }
        .video-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
        }
        .card-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .grade-badge {
            font-size: 0.75rem;
            background: #e3f2fd;
            color: #1976d2;
            padding: 4px 10px;
            border-radius: 20px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 style="color:#03a9fc; margin:0;">All Videos ({{ $videos->count() }})</h2>
            <a href="{{ route('admin.videos.create') }}" class="btn btn-success">
                Add Video
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($videos->count() == 0)
            <div class="text-center py-5">
                <i class="fas fa-video-slash fa-4x text-muted mb-3"></i>
                <p class="text-muted fs-5">No videos yet. <a href="{{ route('admin.videos.create') }}" class="text-primary">Add your first one!</a></p>
            </div>
        @else
            <!-- 6 Videos Per Row -->
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-3">
                @foreach($videos as $video)
                <div class="col">
                    <div class="card video-card shadow-sm h-100">
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/{{ $video->youtube_id }}" 
                                    title="{{ $video->title }}" 
                                    frameborder="0" 
                                    allowfullscreen 
                                    loading="lazy"></iframe>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <h6 class="card-title mb-2">{{ Str::limit($video->title, 40) }}</h6>
                            @if($video->grade)
                                <span class="grade-badge mb-2">{{ $video->grade }}</span>
                            @endif
                            <div class="mt-auto">
                                <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm w-100" 
                                            onclick="return confirm('Delete this video?')">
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
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary px-4">
                Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>