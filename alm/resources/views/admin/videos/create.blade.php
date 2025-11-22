<!DOCTYPE html>
<html>
<head>
    <title>Add Video - Adamside LM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f0f4f8;">
<div class="container py-5">
    <div class="card mx-auto" style="max-width:600px;">
        <div class="card-header bg-primary text-white">
            <h3>Add New Video</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.videos.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control" placeholder="https://youtube.com/watch?v=..." required>
                </div>
                <div class="mb-3">
                    <label>Grade (optional)</label>
                    <input type="text" name="grade" class="form-control" placeholder="e.g. Form 2">
                </div>
                <button type="submit" class="btn btn-primary w-100">Add Video</button>
            </form>
            <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary w-100 mt-2">Back</a>
        </div>
    </div>
</div>
</body>
</html>