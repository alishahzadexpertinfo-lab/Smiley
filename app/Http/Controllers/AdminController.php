<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

  public function dashboard()
{
    $totalUsers = User::where('role', 'user')->count();
    $totalVideos = Video::count();
    $totalViews = Video::sum('views');
    $totalLikes = Video::sum('likes');
    $totalComments = \App\Models\Comment::count();

    $recentVideos = Video::with('user')->latest()->take(10)->get();
    $recentUsers = User::where('role', 'user')->latest()->take(10)->get();
    $recentComments = \App\Models\Comment::with(['user', 'video'])->latest()->take(10)->get();

    return view('admin.dashboard', compact('totalUsers', 'totalVideos', 'totalViews', 'totalLikes', 'totalComments', 'recentVideos', 'recentUsers', 'recentComments'));
}

    public function users()
    {
        $users = User::where('role', 'user')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function videos()
    {
        $videos = Video::with('user')->latest()->paginate(20);
        return view('admin.videos', compact('videos'));
    }

    public function createUser()
    {
        return view('admin.create-user');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:user,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users')->with('success', 'User created successfully!');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:user,admin',
            'bio' => 'nullable|string|max:500',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->bio = $request->bio;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role === 'admin') {
            return back()->with('error', 'Cannot delete admin user!');
        }

        $user->delete();
        return back()->with('success', 'User deleted successfully!');
    }

    public function deleteVideo($id)
    {
        $video = Video::findOrFail($id);
        
        if (file_exists(public_path($video->video_path))) {
            unlink(public_path($video->video_path));
        }

        $video->delete();
        return back()->with('success', 'Video deleted successfully!');
    }
}