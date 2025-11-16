<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index()
    {
        $comments = Comment::with(['user', 'video'])
            ->latest()
            ->paginate(20);
        
        return view('admin.comments', compact('comments'));
    }

    public function hide($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->status = 'hidden';
        $comment->save();

        return back()->with('success', 'Comment hidden successfully!');
    }

    public function unhide($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->status = 'visible';
        $comment->save();

        return back()->with('success', 'Comment is now visible!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully!');
    }
}