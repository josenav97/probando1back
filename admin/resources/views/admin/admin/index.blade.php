@extends('admin.layouts.master')
@section('main-content')
@php
    $super = auth('super_admin')->check() ? 'super.' : '';
@endphp
<div class="card">
    <div class="card-header">Manage Sub-Admins</div>
    <div class="card-body">
        @auth('super_admin')
        <a href="{{ route($super.'admin.sub-admins.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New User</a>
        @else
        @can('create-user')
        <a href="{{ route('admin.sub-admins.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New User</a>
        @endcan
        @endauth
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                <th scope="col">S#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Roles</th>
                <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @forelse ($user->getRoleNames() as $role)
                            <span class="badge bg-primary">{{ $role }}</span>
                        @empty
                        @endforelse
                    </td>
                    <td>
                        <form action="{{ route($super.'admin.sub-admins.destroy', $user->id) }}" method="post">
                            @csrf
                            @method('DELETE')

                            <a href="{{ route($super.'admin.sub-admins.show', $user->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>

                            @auth('super_admin')

                                <a href="{{ route($super.'admin.sub-admins.edit', $user->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this Sub Admin?');"><i class="bi bi-trash"></i> Delete</button>

                            @endauth

                        </form>
                    </td>
                </tr>
                @empty
                    <td colspan="5">
                        <span class="text-danger">
                            <strong>No User Found!</strong>
                        </span>
                    </td>
                @endforelse
            </tbody>
        </table>

        {{ $users->links() }}

    </div>
</div>
    
@endsection