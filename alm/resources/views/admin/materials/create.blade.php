@extends('layouts.app')
@section('content')
<div style="padding:40px;max-width:600px;margin:0 auto;">
    <h2 style="color:#03a9fc;text-align:center;">Upload PDF Material</h2>
    <form method="POST" action="{{ route('admin.materials.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="text" name="title" placeholder="PDF Title" required style="width:100%;padding:15px;margin:15px 0;border:2px solid #03a9fc;border-radius:10px;">
        <input type="file" name="file" accept=".pdf" required style="width:100%;padding:15px;margin:15px 0;">
        <select name="type" required style="width:100%;padding:15px;margin:15px 0;border:2px solid #03a9fc;border-radius:10px;">
            <option value="worksheet">Worksheet</option>
            <option value="notes">Notes</option>
        </select>
        <input type="text" name="grade" placeholder="Grade (e.g. Form 2)" style="width:100%;padding:15px;margin:15px 0;border:2px solid #03a9fc;border-radius:10px;">
        <button type="submit" style="width:100%;padding:15px;background:#03a9fc;color:#fff;border:none;border-radius:10px;font-size:1.2em;">Upload PDF</button>
    </form>
</div>
@endsection