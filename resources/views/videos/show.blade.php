@extends('layouts.app')

@section('title', $video->title . ' - Smiley')

@section('styles')
<style>
    .video-container {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 2rem;
    }
    .main-video-section {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 30px rgba(0,0,0,0.1);
    }
    .video-player {
        width: 100%;
        height: 600px;
        background: #000;
    }
    .video-details {
        padding: 2rem;
    }
    .video-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 1rem;
    }
    .video-stats {
        display: flex;
        align-items: center;
        gap: 2rem;
        padding: 1rem 0;
        border-bottom: 2px solid #f0f0f0;
        margin-bottom: 1rem;
    }
    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #666;
        font-size: 1rem;
    }
    .stat-item i {
        color: var(--primary-color);
    }
    .like-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    .like-btn:hover {
        transform: scale(1.05);
    }
    .like-btn.liked {
        background: #e0e0e0;
        color: var(--primary-color);
    }
    .user-section {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 0;
        margin-bottom: 1rem;
    }
    .user-avatar-large {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
    }
    .user-name {
        font-size: 1.2rem;
        font-weight: 600;
        color: #333;
    }
    .video-description {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 10px;
        color: #666;
        line-height: 1.6;
    }
    .comments-section {
        margin-top: 2rem;
    }
    .comment-form {
        margin-bottom: 2rem;
    }
    .comment-input {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        resize: vertical;
        min-height: 100px;
    }
    .comment-input:focus {
        outline: none;
        border-color: var(--primary-color);
    }
    .comment-item {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 1rem;
    }
    .comment-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .comment-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .comment-author {
        font-weight: 600;
        color: #333;
    }
    .comment-time {
        color: #999;
        font-size: 0.85rem;
    }
    .comment-text {
        color: #666;
        line-height: 1.5;
    }
    .sidebar {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .sidebar-title {
        color: white;
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    .related-video {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        transition: all 0.3s;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }
    .related-video:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    .related-thumbnail {
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
    }
    .related-info {
        padding: 1rem;
    }
    .related-title {
        font-size: 1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .related-meta {
        display: flex;
        gap: 1rem;
        color: #999;
        font-size: 0.85rem;
    }
    @media (max-width: 992px) {
        .video-container {
            grid-template-columns: 1fr;
        }
        .video-player {
            height: 400px;
        }
    }
   
.hidden-comment {
    opacity: 0.6;
    border-left: 3px solid #ffc107;
    padding-left: 1rem;
}
</style>
@endsection

@section('content')
<div class="video-container">
    <div class="main-video-section">
        <video class="video-player" controls>
            <source src="{{ asset($video->video_path) }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        
        <div class="video-details">
            <h1 class="video-title">{{ $video->title }}</h1>
            
            <div class="video-stats">
                <div class="stat-item">
                    <i class="fas fa-eye"></i>
                    <span>{{ number_format($video->views) }} views</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-calendar"></i>
                    <span>{{ $video->created_at->diffForHumans() }}</span>
                </div>
                @auth
                    <button class="like-btn {{ $video->isLikedBy(Auth::id()) ? 'liked' : '' }}" id="likeBtn" data-video-id="{{ $video->id }}">
                        <i class="fas fa-heart"></i>
                        <span id="likeCount">{{ number_format($video->likes) }}</span>
                    </button>
                @else
                    <div class="stat-item">
                        <i class="fas fa-heart"></i>
                        <span>{{ number_format($video->likes) }} likes</span>
                    </div>
                @endauth
            </div>
            
            <div class="user-section">
                <div class="user-avatar-large">{{ strtoupper(substr($video->user->name, 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ $video->user->name }}</div>
                    <div style="color: #999; font-size: 0.9rem;">Content Creator</div>
                </div>
            </div>
            
            @if($video->description)
                <div class="video-description">
                    <strong>Description:</strong><br>
                    {{ $video->description }}
                </div>
            @endif
            
            <div class="comments-section">
                 <h3 style="color: #333; margin-bottom: 1rem;">
                      <i class="fas fa-comments"></i> Comments ({{ $video->comments->where('status', 'visible')->count() }})
                 </h3>
    
    @auth
        <div class="comment-form">
            <textarea class="comment-input" id="commentInput" placeholder="Add a comment..."></textarea>
            <button class="btn btn-primary mt-2" id="submitComment" data-video-id="{{ $video->id }}">
                <i class="fas fa-paper-plane"></i> Post Comment
            </button>
        </div>
    @else
        <div class="alert alert-info">
            Please <a href="{{ route('login') }}">login</a> to comment
        </div>
    @endauth
    
    <div id="commentsList">
        @foreach($video->comments as $comment)
            @if($comment->status === 'visible' || (Auth::check() && Auth::user()->isAdmin()))
                <div class="comment-item {{ $comment->status === 'hidden' ? 'hidden-comment' : '' }}">
                    @if($comment->status === 'hidden' && Auth::check() && Auth::user()->isAdmin())
                        <div style="background: #ffc107; color: #000; padding: 0.5rem; border-radius: 5px; margin-bottom: 0.5rem; font-size: 0.85rem;">
                            <i class="fas fa-eye-slash"></i> This comment is hidden from users
                        </div>
                    @endif
                    <div class="comment-header">
                        <div class="comment-avatar">{{ strtoupper(substr($comment->user->name, 0, 1)) }}</div>
                        <div>
                            <span class="comment-author">{{ $comment->user->name }}</span>
                            <span class="comment-time">• {{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <div class="comment-text">{{ $comment->comment }}</div>
                </div>
            @endif
        @endforeach
    </div>
</div>
        </div>
    </div>
    
    <div class="sidebar">
        <h3 class="sidebar-title"><i class="fas fa-fire"></i> Related Videos</h3>
        @foreach($relatedVideos as $related)
            <a href="{{ route('videos.show', $related->id) }}" class="related-video">
                <div class="related-thumbnail">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="related-info">
                    <h4 class="related-title">{{ $related->title }}</h4>
                    <div class="related-meta">
                        <span><i class="fas fa-eye"></i> {{ number_format($related->views) }}</span>
                        <span><i class="fas fa-heart"></i> {{ number_format($related->likes) }}</span>
                    </div>
                    <div style="color: #666; font-size: 0.85rem; margin-top: 0.5rem;">
                        {{ $related->user->name }}
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#likeBtn').click(function() {
        var videoId = $(this).data('video-id');
        var btn = $(this);
        
        $.post('/videos/' + videoId + '/like', function(response) {
            $('#likeCount').text(response.likes);
            if(response.liked) {
                btn.addClass('liked');
            } else {
                btn.removeClass('liked');
            }
        });
    });
    
    $('#submitComment').click(function() {
        var videoId = $(this).data('video-id');
        var comment = $('#commentInput').val();
        
        if(comment.trim() === '') {
            alert('Please write a comment');
            return;
        }
        
        $.post('/videos/' + videoId + '/comment', {comment: comment}, function(response) {
            if(response.success) {
                var commentHtml = `
                    <div class="comment-item">
                        <div class="comment-header">
                            <div class="comment-avatar">${response.comment.user.name.charAt(0).toUpperCase()}</div>
                            <div>
                                <span class="comment-author">${response.comment.user.name}</span>
                                <span class="comment-time">• just now</span>
                            </div>
                        </div>
                        <div class="comment-text">${response.comment.comment}</div>
                    </div>
                `;
                $('#commentsList').prepend(commentHtml);
                $('#commentInput').val('');
            }
        });
    });
});
</script>
@endsection