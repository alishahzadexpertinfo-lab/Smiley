@extends('layouts.app')

@section('title', 'Admin Dashboard - Smiley')

@section('styles')
<style>
    .admin-header {
        background: linear-gradient(135deg, #ff2d55, #5856d6);
        padding: 3rem 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .admin-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 0.5rem;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    .stat-card {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        text-align: center;
        transition: all 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #333;
        margin-bottom: 0.5rem;
    }
    .stat-label {
        color: #666;
        font-weight: 600;
    }
    .admin-nav {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }
    .admin-nav a {
        padding: 12px 25px;
        background: white;
        color: #333;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    .admin-nav a:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-2px);
    }
    .section-title {
        color: white;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }
    .data-table {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow-x: auto;
        margin-bottom: 2rem;
    }
    .table {
        width: 100%;
        margin: 0;
    }
    .table th {
        background: #f8f9fa;
        padding: 1rem;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #dee2e6;
    }
    .table td {
        padding: 1rem;
        border-bottom: 1px solid #dee2e6;
        color: #666;
    }
    .table tr:hover {
        background: #f8f9fa;
    }
    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .badge-success {
        background: #34c759;
        color: white;
    }
    .badge-primary {
        background: #007aff;
        color: white;
    }
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-header">
    <h1><i class="fas fa-crown"></i> Admin Dashboard</h1>
    <p style="color: rgba(255,255,255,0.9);">Platform Overview & Management</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="color: #007aff;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-value">{{ number_format($totalUsers) }}</div>
        <div class="stat-label">Total Users</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="color: #ff2d55;">
            <i class="fas fa-video"></i>
        </div>
        <div class="stat-value">{{ number_format($totalVideos) }}</div>
        <div class="stat-label">Total Videos</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="color: #5856d6;">
            <i class="fas fa-eye"></i>
        </div>
        <div class="stat-value">{{ number_format($totalViews) }}</div>
        <div class="stat-label">Total Views</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="color: #ff3b30;">
            <i class="fas fa-heart"></i>
        </div>
        <div class="stat-value">{{ number_format($totalLikes) }}</div>
        <div class="stat-label">Total Likes</div>
    </div>
    <div class="stat-card">
    <div class="stat-icon" style="color: #34c759;">
        <i class="fas fa-comments"></i>
    </div>
    <div class="stat-value">{{ number_format($totalComments) }}</div>
    <div class="stat-label">Total Comments</div>
</div>
</div>

<div class="admin-nav">
    <a href="{{ route('admin.users') }}">
        <i class="fas fa-users"></i> Manage Users
    </a>
    <a href="{{ route('admin.videos') }}">
        <i class="fas fa-video"></i> Manage Videos
    </a>
    <a href="{{ route('home') }}">
        <i class="fas fa-home"></i> View Site
    </a>
    <a href="{{ route('admin.comments') }}">
        <i class="fas fa-comments"></i> Manage Comments
    </a>
</div>

<h2 class="section-title"><i class="fas fa-video"></i> Recent Videos</h2>
<div class="data-table">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Uploaded By</th>
                <th>Views</th>
                <th>Likes</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentVideos as $video)
                <tr>
                    <td>#{{ $video->id }}</td>
                    <td>{{ Str::limit($video->title, 40) }}</td>
                    <td>{{ $video->user->name }}</td>
                    <td>{{ number_format($video->views) }}</td>
                    <td>{{ number_format($video->likes) }}</td>
                    <td>{{ $video->created_at->format('M d, Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<h2 class="section-title"><i class="fas fa-users"></i> Recent Users</h2>
<div class="data-table">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Videos</th>
                <th>Joined</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentUsers as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->videos->count() }}</td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                    <td><span class="badge badge-success">Active</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<h2 class="section-title"><i class="fas fa-comments"></i> Recent Comments</h2>
<div class="data-table">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Video</th>
                <th>Comment</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentComments as $comment)
                <tr>
                    <td>#{{ $comment->id }}</td>
                    <td>{{ $comment->user->name }}</td>
                    <td>{{ Str::limit($comment->video->title, 30) }}</td>
                    <td>{{ Str::limit($comment->comment, 50) }}</td>
                    <td>
                        @if($comment->status === 'visible')
                            <span class="badge badge-success">Visible</span>
                        @else
                            <span class="badge" style="background: #ffc107; color: #000;">Hidden</span>
                        @endif
                    </td>
                    <td>{{ $comment->created_at->format('M d, Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection