@extends('layouts.app')

@section('title', 'My Dashboard - Smiley')

@section('styles')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
        padding: 3rem 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .dashboard-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 0.5rem;
    }
    .dashboard-header p {
        color: rgba(255,255,255,0.9);
        font-size: 1.1rem;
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
    .stat-icon.videos {
        color: #ff2d55;
    }
    .stat-icon.views {
        color: #5856d6;
    }
    .stat-icon.likes {
        color: #ff3b30;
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
    .section-title {
        color: white;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }
    .videos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
    }
    .video-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    .video-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .video-thumbnail {
        width: 100%;
        height: 300px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 4rem;
    }
    .video-info {
        padding: 1.5rem;
    }
    .video-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .video-stats {
        display: flex;
        gap: 1.5rem;
        margin-bottom: 1rem;
        color: #666;
        font-size: 0.9rem;
    }
    .video-stats i {
        color: var(--primary-color);
    }
    .video-actions {
        display: flex;
        gap: 0.5rem;
    }
    .btn-sm {
        padding: 8px 15px;
        font-size: 0.9rem;
        border-radius: 8px;
    }
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: rgba(255,255,255,0.1);
        border-radius: 20px;
    }
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    @media (max-width: 768px) {
        .videos-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-user-circle"></i> Welcome, {{ Auth::user()->name }}!</h1>
    <p>Manage your videos and track your performance</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon videos">
            <i class="fas fa-video"></i>
        </div>
        <div class="stat-value">{{ $videos->count() }}</div>
        <div class="stat-label">Total Videos</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon views">
            <i class="fas fa-eye"></i>
        </div>
        <div class="stat-value">{{ number_format($videos->sum('views')) }}</div>
        <div class="stat-label">Total Views</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon likes">
            <i class="fas fa-heart"></i>
        </div>
        <div class="stat-value">{{ number_format($videos->sum('likes')) }}</div>
        <div class="stat-label">Total Likes</div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="section-title mb-0"><i class="fas fa-film"></i> My Videos</h2>
    <a href="{{ route('videos.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Upload New Video
    </a>
</div>

@if($videos->count() > 0)
    <div class="videos-grid">
        @foreach($videos as $video)
            <div class="video-card">
                <div class="video-thumbnail">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="video-info">
                    <h3 class="video-title">{{ $video->title }}</h3>
                    <div class="video-stats">
                        <span><i class="fas fa-eye"></i> {{ number_format($video->views) }}</span>
                        <span><i class="fas fa-heart"></i> {{ number_format($video->likes) }}</span>
                        <span><i class="fas fa-comment"></i> {{ $video->comments->count() }}</span>
                    </div>
                    <div class="video-actions">
                        <a href="{{ route('videos.show', $video->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('videos.edit', $video->id) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('videos.destroy', $video->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this video?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <i class="fas fa-video"></i>
        <h3>No videos yet</h3>
        <p>Start creating content and share with the world!</p>
        <a href="{{ route('videos.create') }}" class="btn btn-primary mt-3">
            <i class="fas fa-upload"></i> Upload Your First Video
        </a>
    </div>
@endif
@endsection