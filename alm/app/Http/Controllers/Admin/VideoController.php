<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->get();
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'youtube_url' => 'required|url',
            'grade' => 'nullable'
        ]);

        $youtubeId = $this->extractYoutubeId($request->youtube_url);

        Video::create([
            'title' => $request->title,
            'youtube_url' => $request->youtube_url,
            'youtube_id' => $youtubeId,
            'grade' => $request->grade
        ]);

        return redirect()->route('admin.videos.index')->with('success', 'Video Added Successfully!');
    }

    public function destroy(Video $video)
    {
        $video->delete();
        return back()->with('success', 'Video Deleted');
    }

    private function extractYoutubeId($url)
    {
        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^&\n?#]+)/', $url, $matches);
        return $matches[1] ?? null;
    }
}