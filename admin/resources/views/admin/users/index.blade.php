@extends('admin.layouts.master')
@section('main-content')
@php
$super = auth('super_admin')->check() ? 'super.' : '';
@endphp

<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Users</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item">
            @auth('super_admin')
              <a href="{{ route('super.admin.users.create') }}" class="btn btn-success">Create</a>
            @else
              @can('create-user')
                <a href="{{ route('admin.users.create') }}" class="btn btn-success">Create</a>
              @endcan
            @endauth
          </li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>

<style>
  svg { height: 25px; }
  /* Hover effect on rows */
  .table-hover tbody tr:hover { background-color: #f1f1f1; }
  /* Center action buttons */
  .action-buttons .btn { margin-right: 0.25rem; margin-bottom: 0.25rem; }
  /* Avatar styling */
  .user-avatar { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; border: 1px solid #ddd; }
</style>

@if($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<!-- Main content -->
<section class="content">
  <!-- Search / Filters -->
  <div class="card mb-3">
    <div class="card-body">
      <form action="{{ route('super.admin.user.search') }}" method="GET" class="row g-3 align-items-end">
        @csrf
        <div class="col-md-3">
          <label for="name" class="form-label">Name</label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Enter user name" value="{{ request('name') }}">>
        </div>
        <div class="col-md-3">
          <label for="mail" class="form-label">Mail</label>
          <input type="email" id="mail" name="mail" class="form-control" placeholder="Enter user email" value="{{ request('email') }}">>
        </div>
        <div class="col-md-2">
          <label for="contact" class="form-label">Contact</label>
          <input type="text" id="contact" name="contact" class="form-control" placeholder="Enter contact number" value="{{ request('contact') }}">
        </div>
       <div class="col-md-2">
          <label for="authenticate" class="form-label">Authenticate</label>
          <select id="authenticate" name="authenticate" class="form-select">
            <option value="" disabled {{ is_null(request('authenticate')) ? 'selected' : '' }}>—</option>
            <option value="0" {{ request('authenticate') === '0' ? 'selected' : '' }}>True</option>
            <option value="1" {{ request('authenticate') === '1' ? 'selected' : '' }}>False</option>
          </select>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Users Table -->
  <div class="card">
    <div class="card-body p-0">
      <table class="table table-bordered table-striped table-hover mb-0">
        <thead class="table-light">
          <tr>
            <th style="width: 1%;">#</th>
            <th style="width: 5%;">Avatar</th>
            <th style="width: 20%;">Name</th>
            <th>Mail</th>
            <th>Age</th>
            <th>Contact</th>
            <th>Authenticate</th>
            <th>Verified</th>
            <th style="width: 25%;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $key => $user)
            @php
              $avatarUrl = $user->profile_pic
                ? 'https://activit.me/public/' . $user->profile_pic
                : 'https://as1.ftcdn.net/v2/jpg/03/46/83/96/1000_F_346839683_6nAPzbhpSkIpb8pmAwufkC7c5eD7wYws.jpg';
            @endphp
            <tr>
              <td>{{ $key + 1 }}</td>
              <td>
                <img src="{{ $avatarUrl }}" alt="avatar" class="user-avatar">
              </td>
              <td>
                <span class="fw-semibold">{{ $user->fname }}</span><br>
                <small class="text-muted">{{ $user->lname }}</small>
              </td>
              <td>{{ $user->email }}</td>
              <td>{{ $user->age }}</td>
              <td>{{ $user->phone }}</td>
              <td>{{ $user->is_delete ? 'False' : 'True' }}</td>
              <td>
                <a href="{{ route($super.'admin.users.toggleVerification', $user->id) }}" class="btn btn-sm">
                  @if($user->verification == '1')
                    <i class="fa fa-check text-success"></i> Unverify
                  @else
                    <i class="fa fa-times text-danger"></i> Verify
                  @endif
                </a>
              </td>
              <td class="action-buttons">
                <a class="btn btn-secondary btn-sm" href="{{ route($super.'admin.users.show', $user->id) }}">
                  <i class="fas fa-eye"></i>
                </a>
                <a class="btn btn-info btn-sm" href="{{ route($super.'admin.users.edit', $user->id) }}">
                  <i class="fas fa-pencil-alt"></i> Edit
                </a>
                <form action="{{ route($super.'admin.users.destroy', $user->id) }}" method="post" class="d-inline">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="btn btn-{{ $user->is_delete ? 'success' : 'warning' }} btn-sm"
                          onclick="return confirm('Are you sure to {{ $user->is_delete ? 'Activate' : 'Deactivate' }}?')">
                    <i class="fas fa-{{ $user->is_delete ? 'check-circle' : 'times-circle' }}"></i>
                    {{ $user->is_delete ? 'Activate' : 'Inactive' }}
                  </button>
                </form>
                <a class="btn btn-danger btn-sm" href="{{ route($super.'admin.user.delete', $user->id) }}"
                   onclick="return confirm('Confirm user deletion?')">
                  <i class="fas fa-trash-alt"></i> Delete
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      {{-- Pagination --}}
            {{-- Custom Pagination --}}
      @if($users->lastPage() > 1)
        <div class="card-footer d-flex justify-content-between align-items-center">

          {{-- page links --}}
          <ul class="pagination mb-0">
            {{-- First --}}
            <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $users->url(1) }}">« First</a>
            </li>
            {{-- Prev --}}
            <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $users->previousPageUrl() }}">‹ Prev</a>
            </li>
            {{-- Numbers --}}
            @for ($i = 1; $i <= $users->lastPage(); $i++)
              <li class="page-item {{ $users->currentPage()==$i ? 'active' : '' }}">
                <a class="page-link" href="{{ $users->url($i) }}">{{ $i }}</a>
              </li>
            @endfor
            {{-- Next --}}
            <li class="page-item {{ $users->currentPage()==$users->lastPage() ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $users->nextPageUrl() }}">Next ›</a>
            </li>
            {{-- Last --}}
            <li class="page-item {{ $users->currentPage()==$users->lastPage() ? 'disabled' : '' }}">
              <a class="page-link" href="{{ $users->url($users->lastPage()) }}">Last »</a>
            </li>
          </ul>

          {{-- Go to page --}}
          <form action="{{ route('super.admin.user.search') }}" method="GET" class="d-inline-flex align-items-center">
            <label for="gotoPage" class="me-2 mb-0">Go to page:</label>
            <input
              type="number"
              id="gotoPage"
              name="page"
              class="form-control form-control-sm me-2"
              style="width: 70px"
              min="1"
              max="{{ $users->lastPage() }}"
              value="{{ $users->currentPage() }}"
            >
            <button type="submit" class="btn btn-sm btn-primary">Go</button>
            {{-- si usas filtros, reenvía aquí también los parámetros --}}
            @if(request('name'))        <input type="hidden" name="name"        value="{{ request('name') }}">        @endif
            @if(request('mail'))        <input type="hidden" name="mail"        value="{{ request('mail') }}">        @endif
            @if(request('contact'))     <input type="hidden" name="contact"     value="{{ request('contact') }}">     @endif
            @if(request('authenticate'))<input type="hidden" name="authenticate" value="{{ request('authenticate') }}">@endif
          </form>

        </div>
      @endif

    </div>
  </div>
</section>
@endsection
