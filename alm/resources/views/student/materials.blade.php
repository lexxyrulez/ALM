@extends('student.layout')
@section('title', 'PDF Materials')

@section('content')
<h2 class="mb-4 text-danger">PDF Materials</h2>

@if($materials->count() == 0)
    <div class="text-center py-5">
        <p class="text-muted fs-4">No PDF materials yet.</p>
    </div>
@else
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-4">
        @foreach($materials as $material)
        <div class="col">
            <div class="card h-100 shadow text-center p-4">
                <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                <h6>{{ Str::limit($material->title, 35) }}</h6>
                <p class="small text-muted">
                    {{ ucfirst($material->type) }}
                    @if($material->grade) • {{ $material->grade }} @endif
                </p>
                <a href="{{ Storage::url($material->file_path) }}" target="_blank" 
                   class="btn btn-outline-danger btn-sm">Open PDF</a>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection