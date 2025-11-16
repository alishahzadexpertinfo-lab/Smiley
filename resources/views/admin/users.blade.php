@extends('layouts.app')

@section('title', 'Manage Users - Admin')

@section('styles')
<style>
    .page-header {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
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
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        margin-right: 10px;
    }
    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 6px;
        margin-right: 5px;
    }
    .badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .badge-primary {
        background: #007aff;
        color: white;
    }
    .badge-danger {
        background: #ff3b30;
        color: white;
    }
    @media (max-width: 768px) {
        .table {
            font-size: 0.9rem;
        }
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1><i class="fas fa-users"></i> Manage Users</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Add New User
    </a>
</div>

<div class="data-table">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Role</th>
                <th>Videos</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td>
                        <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        {{ $user->name }}
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge badge-danger">Admin</span>
                        @else
                            <span class="badge badge-primary">User</span>
                        @endif
                    </td>
                    <td>{{ $user->videos->count() }}</td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure? This will delete all user videos too!');">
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
        {{ $users->links() }}
    </div>
</div>
@endsection