@extends('layouts.app')

@section('title', 'Edit User - Admin')

@section('styles')
<style>
    .admin-container {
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
    .form-control, .form-select {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s;
    }
    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(255, 45, 85, 0.1);
    }
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }
    .btn-update {
        width: 100%;
        padding: 15px;
        font-size: 1.1rem;
        font-weight: 700;
        margin-top: 1rem;
    }
    .user-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
        font-weight: 700;
        margin: 0 auto 2rem;
    }
    .info-box {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }
    .info-box p {
        margin: 0;
        color: #666;
        font-size: 0.9rem;
    }
</style>
@endsection

@section('content')
<div class="admin-container">
    <h1 class="page-title">
        <i class="fas fa-user-edit"></i> Edit User
    </h1>

    <div class="user-avatar">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-user"></i> Full Name *
            </label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-envelope"></i> Email Address *
            </label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-user-shield"></i> Role *
            </label>
            <select name="role" class="form-select" required>
                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-align-left"></i> Bio
            </label>
            <textarea name="bio" class="form-control" placeholder="User bio...">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div class="info-box">
            <p><i class="fas fa-info-circle"></i> <strong>Change Password (Optional)</strong></p>
            <p>Leave password field empty if you don't want to change the password</p>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-lock"></i> New Password
            </label>
            <input type="password" name="password" class="form-control" placeholder="Enter new password">
        </div>

        <button type="submit" class="btn btn-primary btn-update">
            <i class="fas fa-save"></i> Update User
        </button>

        <a href="{{ route('admin.users') }}" class="btn btn-secondary btn-update" style="margin-top: 0.5rem;">
            <i class="fas fa-times"></i> Cancel
        </a>
    </form>
</div>
@endsection