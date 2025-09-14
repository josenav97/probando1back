@extends('admin.layouts.master')
@section('main-content')
<style>
    body {
        background-color: #f8f9fa;
        padding-top: 40px;
    }
    .card {
        position: relative; /* para posicionar el botón dentro */
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        padding-bottom: 3.5rem; /* espacio para los botones */
    }
    .card-header {
        border-bottom: none;
    }
    .card-header h2 {
        margin-bottom: 0;
    }
    .user-info {
        list-style: none;
        padding-left: 0;
    }
    .user-info li {
        margin-bottom: 15px;
    }
    .user-info strong {
        font-weight: bold;
        color: #F87E0F;
    }
    .profile-pic {
        max-width: 200px;
        border-radius: 8px;
        display: block;
        margin: 0 auto 1rem;
    }
    /* Mantengo .btn-edit por si la usas en otros sitios, pero ya no lo aplicaré al Edit aquí */
    .btn-edit {
      position: absolute;
      bottom: 1rem;
      right: 1rem;
      background-color: #F87E0F;
      color: #fff;
      border-radius: 8px;
      padding: 8px 16px;
      font-weight: bold;
      font-size: 16px;
      text-decoration: none;
      z-index: 10;
    }
    .btn-edit:hover {
      background-color: #e66a0c;
      color: #fff;
    }
</style>

@php
  $super = auth('super_admin')->check() ? 'super.' : '';
@endphp

<div class="container">
  <div class="row justify-content-center mt-2">
    <div class="col-md-8">
      <div class="card">

        <div class="card-header">
          <h2>User Details</h2>
        </div>
        <div class="card-body">

          {{-- Foto de perfil al principio --}}
          @if($user->profile_pic)
            @php
              $url = 'https://activit.me/public/' . $user->profile_pic;
            @endphp
            <img src="{{ $url }}"
                 alt="Profile Picture"
                 class="profile-pic">
          @endif

          <ul class="user-info">
            <li><strong>First Name:</strong> {{ $user->fname }}</li>
            <li><strong>Last Name:</strong>  {{ $user->lname }}</li>
            <li><strong>Email:</strong>      {{ $user->email }}</li>
            <li><strong>Phone:</strong>      {{ $user->phone ?: 'N/A' }}</li>
            <li><strong>Location:</strong>   {{ $user->location->city ?? 'N/A' }}</li>
            <li><strong>Age:</strong>        {{ $user->age ?: 'N/A' }}</li>
          </ul>

        </div>

        {{-- Botones flotantes alineados uno al lado del otro --}}
        <div style="position: absolute; bottom: 1rem; right: 1rem; display: flex; gap: 0.5rem;">

          {{-- 1) Toggle Inactive/Activate --}}
          <form action="{{ route($super.'admin.users.destroy', $user->id) }}"
                method="POST"
                class="m-0 p-0">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="btn btn-warning btn-sm"
                    onclick="return confirm('¿Seguro que quieres {{ $user->is_delete ? 'activar' : 'desactivar' }} este usuario?')">
              <i class="fas fa-{{ $user->is_delete ? 'check-circle' : 'times-circle' }}"></i>
              {{ $user->is_delete ? 'Activate' : 'Inactive' }}
            </button>
          </form>

          {{-- 2) Editar (sin la clase btn-edit) --}}
          <a href="{{ route($super.'admin.users.edit', $user->id) }}"
             class="btn btn-info btn-sm"
             style="background-color: #F87E0F; color: #fff; border-radius: 8px; padding: 8px 16px;">
            <i class="fas fa-pencil-alt"></i> Edit
          </a>

          {{-- 3) Eliminar --}}
          <a href="{{ route($super.'admin.user.delete', $user->id) }}"
             class="btn btn-danger btn-sm"
             style="border-radius: 8px; padding: 8px 16px;"
             onclick="return confirm('Are you sure you want to delete this user?')">
            <i class="fas fa-trash-alt"></i> Delete
          </a>

        </div>

      </div>
    </div>
  </div>
</div>
@endsection
