@extends('layouts.app')

@section('title', 'Edit Video - Smiley')

@section('styles')
<style>
    .edit-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    .page-title {
        text-align: center;
        color: #333;
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 2rem;
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
        display: block;
    }
    .form-control {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s;
    }
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(255, 45, 85, 0.1);
    }
    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }
    .btn-update {
        width: 100%;
        padding: 15px;
        font-size: 1.1rem;
        font-weight: 700;
        margin-top: 1rem;
    }
    .video-preview {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        text-align: center;
    }
    .video-preview video {
        width: 100%;
        max-height: 400px;
        border-radius: 10px;
        background: #000;
    }
</style>
@endsection

@section('content')
<div class="edit-container">
    <h1 class="page-title">
        <i class="fas fa-edit"></i> Edit Video
    </h1>
    
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <div class="video-preview">
        <video controls>
            <source src="{{ asset($video->video_path) }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
    
    <form action="{{ route('videos.update', $video->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-heading"></i> Video Title *
            </label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $video->title) }}" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-align-left"></i> Description
            </label>
            <textarea name="description" class="form-control">{{ old('description', $video->description) }}</textarea>
        </div>
        
        <button type="submit" class="btn btn-primary btn-update">
            <i class="fas fa-save"></i> Update Video
        </button>
        
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary btn-update" style="margin-top: 0.5rem;">
            <i class="fas fa-times"></i> Cancel
        </a>
    </form>
</div>
@endsection