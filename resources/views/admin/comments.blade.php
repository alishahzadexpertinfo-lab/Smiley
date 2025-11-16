@extends('layouts.app')

@section('title', 'Manage Comments - Admin')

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
    .table tr.hidden-row {
        background: #fff3cd;
    }
    .comment-text {
        max-width: 300px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 6px;
        margin-right: 5px;
        white-space: nowrap;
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
    .badge-warning {
        background: #ffc107;
        color: #000;
    }
    .user-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        margin-right: 8px;
        font-size: 0.85rem;
    }
    .btn-warning {
        background: #ffc107;
        color: #000;
        border: none;
    }
    .btn-warning:hover {
        background: #ffb300;
        color: #000;
    }
    .btn-info {
        background: #17a2b8;
        color: white;
        border: none;
    }
    .btn-info:hover {
        background: #138496;
        color: white;
    }
    @media (max-width: 768px) {
        .table {
            font-size: 0.85rem;
        }
        .comment-text {
            max-width: 150px;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="fas fa-comments"></i> Manage Comments</h1>
    <p style="color: #666; margin-top: 0.5rem; margin-bottom: 0;">Moderate and manage all comments across the platform</p>
</div>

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
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comments as $comment)
                <tr class="{{ $comment->status === 'hidden' ? 'hidden-row' : '' }}">
                    <td>#{{ $comment->id }}</td>
                    <td>
                        <div class="user-avatar">{{ strtoupper(substr($comment->user->name, 0, 1)) }}</div>
                        {{ $comment->user->name }}
                    </td>
                    <td>
                        <a href="{{ route('videos.show', $comment->video->id) }}" target="_blank" style="color: #007aff; text-decoration: none;">
                            {{ Str::limit($comment->video->title, 30) }}
                        </a>
                    </td>
                    <td>
                        <div class="comment-text">{{ $comment->comment }}</div>
                    </td>
                    <td>
                        @if($comment->status === 'visible')
                            <span class="badge badge-success">
                                <i class="fas fa-eye"></i> Visible
                            </span>
                        @else
                            <span class="badge badge-warning">
                                <i class="fas fa-eye-slash"></i> Hidden
                            </span>
                        @endif
                    </td>
                    <td>{{ $comment->created_at->format('M d, Y') }}</td>
                    <td>
                        @if($comment->status === 'visible')
                            <form action="{{ route('admin.comments.hide', $comment->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-sm" title="Hide Comment">
                                    <i class="fas fa-eye-slash"></i> Hide
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.comments.unhide', $comment->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-info btn-sm" title="Show Comment">
                                    <i class="fas fa-eye"></i> Show
                                </button>
                            </form>
                        @endif
                        
                        <form action="{{ route('admin.comments.delete', $comment->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this comment?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" title="Delete Comment">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem;">
                        <i class="fas fa-comments" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem; display: block;"></i>
                        <p style="color: #999;">No comments found</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="mt-4">
        {{ $comments->links() }}
    </div>
</div>

<div style="background: white; padding: 2rem; border-radius: 15px; margin-top: 2rem; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
    <h3 style="color: #333; margin-bottom: 1rem;"><i class="fas fa-info-circle"></i> Comment Moderation Guide</h3>
    <ul style="color: #666; line-height: 2;">
        <li><strong>Hide:</strong> Temporarily hide inappropriate comments from public view (can be unhidden later)</li>
        <li><strong>Show:</strong> Make hidden comments visible again to all users</li>
        <li><strong>Delete:</strong> Permanently remove comments (cannot be recovered)</li>
        <li>Hidden comments are highlighted in yellow for easy identification</li>
        <li>Users can still see their own comments even when hidden</li>
    </ul>
</div>
@endsection