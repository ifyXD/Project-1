@extends('layouts.main')

@section('title', 'add users')

@section('content')

<div class="form-wrapper">
    <div class="form-container">
        <div class="title">
            {{ isset($user) ? 'Edit User' : 'Add New User' }}
        </div>

        <form action="{{ isset($user) ? route('users.update', $user->id) : route('users.store') }}" method="POST">
            @csrf
            @if(isset($user))
                @method('PUT')
            @endif

            <div class="input-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
            </div>

            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
            </div>

            <div class="input-group">
                <label for="password">Password {{ isset($user) ? '(leave blank to keep current)' : '' }}</label>
                <input type="password" id="password" name="password" {{ isset($user) ? '' : 'required' }}>
            </div>

            <div class="input-group">
                <button type="submit" class="btn submit">
                    {{ isset($user) ? 'Update User' : 'Create User' }}
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.form-wrapper {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 40px 20px;
    margin-left: 220px;
    margin-top: 20px;
    transition: margin-left 0.3s ease;
    min-height: calc(100vh - 100px);
}

.sidebar.closed ~ .form-wrapper {
    margin-left: 70px;
}

@media (max-width: 768px) {
    .form-wrapper {
        margin-left: 20px;
        margin-right: 20px;
        padding: 30px 15px;
    }
}

.form-container {
    width: 100%;
    max-width: 450px;
    padding: 30px;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    box-sizing: border-box;
}

.title {
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 25px;
    color: #111827;
}

.input-group {
    margin-bottom: 18px;
}

.input-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #374151;
    font-size: 14px;
}

.input-group input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 14px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.input-group input:focus {
    outline: none;
    border-color: #60a5fa;
    box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.12);
}

.btn.submit {
    width: 100%;
    padding: 12px;
    background: #2e9e73;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: background 0.2s ease;
}

.btn.submit:hover {
    background: #248a63;
}
</style>

@endsection