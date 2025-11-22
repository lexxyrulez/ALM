<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\Material;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('student.dashboard');
    }

    public function videos()
    {
        $videos = Video::latest()->get();
        return view('student.videos', compact('videos'));
    }

    public function materials()
    {
        $materials = Material::latest()->get();
        return view('student.materials', compact('materials'));
    }
}