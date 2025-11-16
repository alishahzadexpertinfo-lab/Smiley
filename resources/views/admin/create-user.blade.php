@extends('layouts.app')

@section('title', 'Create User - Admin')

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
    .btn-create {
        width: 100%;
        padding: 15px;
        font-size: 1.1rem;
        font-weight: 700;
        margin-top: 1rem;
    }
</style>
@endsection

@section('content')
<div class="admin-container">
    <h1 class="page-title">
        <i class="fas fa-user-plus"></i> Create New User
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

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-user"></i> Full Name *
            </label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-envelope"></i> Email Address *
            </label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-lock"></i> Password *
            </label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="form-group">
            <label class="form-label">
                <i class="fas fa-user-shield"></i> Role *
            </label>
            <select name="role" class="form-select" required>
                <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-create">
            <i class="fas fa-user-plus"></i> Create User
        </button>

        <a href="{{ route('admin.users') }}" class="btn btn-secondary btn-create" style="margin-top: 0.5rem;">
            <i class="fas fa-times"></i> Cancel
        </a>
    </form>
</div>
@endsection