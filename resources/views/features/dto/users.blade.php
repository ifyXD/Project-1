@extends('layouts.main')

@section('title', 'Manage Users')

@section('content')

<!-- HEADER -->
<div class="page-header">
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>›</span>
        <span class="current">Users</span>
    </div>

    <a href="{{ route('users.create') }}" class="btn-add">+ Add User</a>
</div>

<!-- TABLE CONTAINER -->
<div class="table-usercontainer">
    <div class="table-wrapper">
        <h1>Manage Users</h1>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                    @forelse($users ?? [] as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role ?? 'User' }}</td>
                        <td>
                                <a href="{{ route('users.edit', $user->id) }}" class="btn edit">Edit</a>

                                  <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn delete" onclick="return confirm('Delete this user?')">Delete</button>
                                </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">No users found</td>
                    </tr>
                    @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection