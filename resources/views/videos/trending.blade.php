@extends('layouts.app')

@section('title', 'Trending Videos - Smiley')

@section('styles')
<style>
    .trending-header {
        background: linear-gradient(135deg, #ff2d55, #ff6b35);
        padding: 3rem 2rem;
        border-radius: 20px;
        margin-bottom: 2rem;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .trending-header h1 {
        font-size: 3rem;
        font-weight: 800;
        color: white;
        margin-bottom: 0.5rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    .trending-header p {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.9);
    }
    .video-grid {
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
        cursor: pointer;
        text-decoration: none;
        display: block;
        position: relative;
    }
    .video-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    }
    .video-thumbnail {
        width: 100%;
        height: 350px;
        background: linear-gradient(135deg, #ff2d55, #ff6b35);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 4rem;
        position: relative;
    }
    .trending-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(255, 255, 255, 0.95);
        color: #ff2d55;
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 5px;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }
    .video-info {
        padding: 1.5rem;
    }
    .video-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .video-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    .video-meta i {
        color: var(--primary-color);
    }
    .video-meta .fire {
        color: #ff6b35;
    }
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    .user-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.8rem;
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
        .trending-header h1 {
            font-size: 2rem;
        }
        .video-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="trending-header">
    <h1><i class="fas fa-fire"></i> Trending Now</h1>
    <p>Most popular videos based on likes and views</p>
</div>

@if($videos->count() > 0)
    <div class="video-grid">
        @foreach($videos as $index => $video)
            <a href="{{ route('videos.show', $video->id) }}" class="video-card">
                <div class="video-thumbnail">
                    @if($index < 3)
                        <div class="trending-badge">
                            <i class="fas fa-fire"></i> #{{ $index + 1 }}
                        </div>
                    @endif
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="video-info">
                    <h3 class="video-title">{{ $video->title }}</h3>
                    <div class="video-meta">
                        <span><i class="fas fa-eye"></i> {{ number_format($video->views) }}</span>
                        <span><i class="fas fa-heart fire"></i> {{ number_format($video->likes) }}</span>
                        <span><i class="fas fa-comment"></i> {{ $video->comments->count() }}</span>
                    </div>
                    <div class="user-info">
                        <div class="user-avatar">{{ strtoupper(substr($video->user->name, 0, 1)) }}</div>
                        <span style="color: #666;">{{ $video->user->name }}</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
    
    <div class="mt-4">
        {{ $videos->links() }}
    </div>
@else
    <div class="empty-state">
        <i class="fas fa-fire"></i>
        <h3>No trending videos yet</h3>
        <p>Be the first to create viral content!</p>
        @auth
            <a href="{{ route('videos.create') }}" class="btn btn-primary mt-3">
                <i class="fas fa-upload"></i> Upload Video
            </a>
        @endauth
    </div>
@endif
@endsection