@extends('layouts.app')

@section('title', 'Upload Video - Smiley')

@section('styles')
<style>
    .upload-container {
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
    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    .file-input-wrapper input[type=file] {
        position: absolute;
        left: -9999px;
    }
    .file-input-label {
        display: block;
        padding: 2rem;
        background: #f8f9fa;
        border: 3px dashed #d0d0d0;
        border-radius: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    .file-input-label:hover {
        background: #e9ecef;
        border-color: var(--primary-color);
    }
    .file-input-label i {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    .file-name {
        margin-top: 1rem;
        color: #666;
        font-weight: 600;
    }
    .btn-upload {
        width: 100%;
        padding: 15px;
        font-size: 1.1rem;
        font-weight: 700;
        margin-top: 1rem;
    }
    .alert {
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    .upload-tips {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 10px;
        margin-top: 2rem;
    }
    .upload-tips h4 {
        color: #333;
        margin-bottom: 1rem;
    }
    .upload-tips ul {
        margin: 0;
        padding-left: 1.5rem;
        color: #666;
    }
    .upload-tips li {
        margin-bottom: 0.5rem;
    }
</style>
@endsection

@section('content')
<div class="upload-container">
    <h1 class="page-title">
        <i class="fas fa-cloud-upload-alt"></i> Upload Your Video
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
    
    <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-heading"></i> Video Title *
            </label>
            <input type="text" name="title" class="form-control" placeholder="Enter an awesome title..." value="{{ old('title') }}" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-align-left"></i> Description
            </label>
            <textarea name="description" class="form-control" placeholder="Tell viewers about your video...">{{ old('description') }}</textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-video"></i> Video File *
            </label>
            <div class="file-input-wrapper">
                <input type="file" name="video" id="videoFile" accept="video/mp4,video/mov,video/avi,video/wmv" required>
                <label for="videoFile" class="file-input-label">
                    <div>
                        <i class="fas fa-cloud-upload-alt"></i>
                        <div style="font-weight: 600; font-size: 1.1rem; margin-top: 0.5rem;">
                            Click to select video
                        </div>
                        <div style="color: #999; margin-top: 0.5rem;">
                            MP4, MOV, AVI, or WMV (Max 100MB)
                        </div>
                    </div>
                </label>
            </div>
            <div class="file-name" id="fileName"></div>
        </div>
        
        <button type="submit" class="btn btn-primary btn-upload">
            <i class="fas fa-upload"></i> Upload Video
        </button>
    </form>
    
    <div class="upload-tips">
        <h4><i class="fas fa-lightbulb"></i> Upload Tips</h4>
        <ul>
            <li>Keep your video under 100MB for faster upload</li>
            <li>Use descriptive titles to attract more viewers</li>
            <li>MP4 format works best for compatibility</li>
            <li>Make sure your video is appropriate for all audiences</li>
        </ul>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('videoFile').addEventListener('change', function(e) {
    var fileName = e.target.files[0] ? e.target.files[0].name : '';
    if(fileName) {
        document.getElementById('fileName').innerHTML = '<i class="fas fa-file-video"></i> ' + fileName;
    }
});
</script>
@endsection