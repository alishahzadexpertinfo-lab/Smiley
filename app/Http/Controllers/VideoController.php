<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index()
    {
        $videos = Video::with('user')->latest()->paginate(12);
        return view('videos.index', compact('videos'));
    }

    public function show($id)
    {
        $video = Video::with(['user', 'comments' => function($query) {
            $query->with('user')->latest();
        }])->findOrFail($id);
        
        $video->increment('views');
        
        $relatedVideos = Video::where('id', '!=', $id)
            ->with('user')
            ->latest()
            ->take(6)
            ->get();

        return view('videos.show', compact('video', 'relatedVideos'));
    }

    public function create()
    {
        return view('videos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'video' => 'required|mimes:mp4,mov,avi,wmv|max:102400'
        ]);

        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = time() . '_' . uniqid() . '.' . $video->getClientOriginalExtension();
            $video->move(public_path('videos'), $videoName);

            Video::create([
                'user_id' => Auth::id(),
                'title' => $request->title,
                'description' => $request->description,
                'video_path' => 'videos/' . $videoName,
            ]);

            return redirect()->route('user.dashboard')->with('success', 'Video uploaded successfully!');
        }

        return back()->with('error', 'Video upload failed!');
    }

    public function edit($id)
    {
        $video = Video::where('user_id', Auth::id())->findOrFail($id);
        return view('videos.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
        ]);

        $video->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Video updated successfully!');
    }

    public function destroy($id)
    {
        $video = Video::where('user_id', Auth::id())->findOrFail($id);
        
        if (file_exists(public_path($video->video_path))) {
            unlink(public_path($video->video_path));
        }

        $video->delete();

        return redirect()->route('user.dashboard')->with('success', 'Video deleted successfully!');
    }

    public function like($id)
    {
        $video = Video::findOrFail($id);
        $userId = Auth::id();

        $existingLike = Like::where('user_id', $userId)
            ->where('video_id', $id)
            ->first();

        if ($existingLike) {
            $existingLike->delete();
            $video->decrement('likes');
            return response()->json(['liked' => false, 'likes' => $video->likes]);
        } else {
            Like::create([
                'user_id' => $userId,
                'video_id' => $id
            ]);
            $video->increment('likes');
            return response()->json(['liked' => true, 'likes' => $video->likes]);
        }
    }

    public function comment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|max:500'
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'video_id' => $id,
            'comment' => $request->comment,
            'status' => 'visible'
        ]);

        $comment->load('user');

        return response()->json([
            'success' => true,
            'comment' => $comment
        ]);
    }
}