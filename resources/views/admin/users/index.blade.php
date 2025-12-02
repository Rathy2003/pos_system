@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="container-fluid">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Users</h5>
                        <small class="text-muted">Manage your users</small>
                    </div>
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        Add New User
                    </a>
                </div>
            </div>
        </div>
    <div class="card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="mb-3 gap-3">
                <form class="d-flex gap-3" action="{{ route('users.index') }}" method="GET">
                    <input type="text" name="search" id="search" class="form-control" placeholder="Search" style="max-width: 400px;">

                    <div class="d-flex gap-3">
                        <select name="role" id="role" class="form-control text-capitalize" style="min-width: 150px;">
                            <option value="all" {{ $request->role == 'all' ? 'selected' : '' }}>All</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" class="text-capitalize" {{ $request->role == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-primary" style="min-width: 180px" id="filterButton">Apply Filter</button>
                </div>
                </form>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Store</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-capitalize">{{ $user->roles->pluck('name')->implode(', ') }}</td>
                            <td>{{ $user->store->name }}</td>
                            <td>
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                &nbsp;
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
