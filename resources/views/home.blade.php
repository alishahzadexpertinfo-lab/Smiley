@extends('layouts.app')

@section('title', 'Smiley - Share Your Moments')

@section('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
        padding: 4rem 0;
        border-radius: 20px;
        margin-bottom: 3rem;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .hero-section h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1rem;
        color: white;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    .hero-section p {
        font-size: 1.3rem;
        margin-bottom: 2rem;
        color: rgba(255,255,255,0.9);
    }
    .video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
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
    }
    .video-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    }
    .video-thumbnail {
        width: 100%;
        height: 350px;
        object-fit: cover;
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
    }
    .video-meta i {
        color: var(--primary-color);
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
        margin-top: 2rem;
    }
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 2rem;
        }
        .video-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="hero-section">
    <h1><i class="fas fa-smile"></i> Welcome to Smiley</h1>
    <p>Share your moments, watch amazing videos, and connect with the world!</p>
    @guest
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">
            <i class="fas fa-user-plus"></i> Get Started
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
            <i class="fas fa-sign-in-alt"></i> Sign In
        </a>
    @else
        <a href="{{ route('videos.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-upload"></i> Upload Video
        </a>
    @endguest
</div>

<h2 class="text-white mb-4"><i class="fas fa-fire"></i> Trending Videos</h2>

@if($videos->count() > 0)
    <div class="video-grid">
        @foreach($videos as $video)
            <a href="{{ route('videos.show', $video->id) }}" class="video-card">
                <div class="video-thumbnail">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="video-info">
                    <h3 class="video-title">{{ $video->title }}</h3>
                    <div class="video-meta">
                        <span><i class="fas fa-eye"></i> {{ number_format($video->views) }}</span>
                        <span><i class="fas fa-heart"></i> {{ number_format($video->likes) }}</span>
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
        <i class="fas fa-video"></i>
        <h3>No videos yet</h3>
        <p>Be the first to upload a video!</p>
        @auth
            <a href="{{ route('videos.create') }}" class="btn btn-primary mt-3">
                <i class="fas fa-upload"></i> Upload Now
            </a>
        @endauth
    </div>
@endif
@endsection