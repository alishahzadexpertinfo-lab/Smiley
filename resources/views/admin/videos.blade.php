@extends('layouts.app')

@section('title', 'Manage Videos - Admin')

@section('styles')
<style>
    .page-header {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .page-header h1 {
        color: #333;
        font-size: 2rem;
        font-weight: 800;
        margin: 0;
    }
    .data-table {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow-x: auto;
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
        text-align: left;
    }
    .table td {
        padding: 1rem;
        border-bottom: 1px solid #dee2e6;
        color: #666;
        vertical-align: middle;
    }
    .table tr:hover {
        background: #f8f9fa;
    }
    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 6px;
    }
    @media (max-width: 768px) {
        .table {
            font-size: 0.9rem;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="fas fa-video"></i> Manage Videos</h1>
</div>

<div class="data-table">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Uploaded By</th>
                <th>Views</th>
                <th>Likes</th>
                <th>Comments</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($videos as $video)
                <tr>
                    <td>#{{ $video->id }}</td>
                    <td>{{ Str::limit($video->title, 30) }}</td>
                    <td>{{ $video->user->name }}</td>
                    <td>{{ number_format($video->views) }}</td>
                    <td>{{ number_format($video->likes) }}</td>
                    <td>{{ $video->comments->count() }}</td>
                    <td>{{ $video->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('videos.show', $video->id) }}" class="btn btn-primary btn-sm" target="_blank">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <form action="{{ route('admin.videos.delete', $video->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this video?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="mt-4">
        {{ $videos->links() }}
    </div>
</div>
@endsection