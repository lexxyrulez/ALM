@extends('student.layout')
@section('title', 'Learning Videos')

@section('content')
<h2 class="mb-4 text-primary">Learning Videos</h2>

@if($videos->count() == 0)
    <div class="text-center py-5">
        <p class="text-muted fs-4">No videos available yet.</p>
    </div>
@else
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-4">
        @foreach($videos as $video)
        <div class="col">
            <div class="card h-100 shadow">
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/{{ $video->youtube_id }}" 
                            allowfullscreen loading="lazy"></iframe>
                </div>
                <div class="card-body p-3 text-center">
                    <h6 class="mb-2">{{ Str::limit($video->title, 40) }}</h6>
                    @if($video->grade)
                        <span class="badge bg-primary">{{ $video->grade }}</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection