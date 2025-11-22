@extends('student.layout')
@section('title', 'Dashboard')

@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-primary mb-3">
        Welcome back, {{ auth()->user()->name }}!
    </h1>
    <p class="lead text-muted">Choose a section from the left menu to start learning</p>
    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card shadow p-5 text-center">
                <h3>Learning Videos</h3>
                <p>Watch educational videos</p>
                <a href="{{ route('student.videos') }}" class="btn btn-primary">Go to Videos</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow p-5 text-center">
                <h3>PDF Materials</h3>
                <p>Download worksheets & notes</p>
                <a href="{{ route('student.materials') }}" class="btn btn-danger">Go to PDFs</a>
            </div>
        </div>
    </div>
</div>
@endsection