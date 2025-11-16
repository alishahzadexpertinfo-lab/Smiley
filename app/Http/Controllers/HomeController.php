<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $videos = Video::with('user')->latest()->paginate(12);
        return view('home', compact('videos'));
    }

    public function trending()
    {
        $videos = Video::with('user')
            ->orderBy('likes', 'desc')
            ->orderBy('views', 'desc')
            ->paginate(12);
        
        return view('videos.trending', compact('videos'));
    }
}