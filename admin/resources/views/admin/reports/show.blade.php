{{-- resources/views/admin/reports/show.blade.php --}}
@extends('admin.layouts.master')

@section('main-content')
@php
    /*  Añade prefijo super.admin. si el usuario logueado es super‑admin  */
    $super = auth('super_admin')->check() ? 'super.' : '';
@endphp

{{-- ─── Encabezado ─────────────────────────────────────────────────── --}}
<h2>
  <a href="{{ route($super . 'admin.events.show', $event->id) }}"
     class="text-decoration-none">
    {{ $event->title }}
  </a>
  <small>#{{ $event->id }}</small>
</h2>

{{-- ─── Botones Keep / Delete ──────────────────────────────────────── --}}
<div class="mb-3">
  <form method="POST" action="{{ route('super.admin.reports.keep', $event) }}" class="d-inline">
    @csrf
    <button class="btn btn-success">Keep</button>
  </form>

  <form method="POST"
        action="{{ route('super.admin.reports.delete', $event) }}"
        onsubmit="return confirm('Delete this event permanently?')"
        class="d-inline">
    @csrf @method('DELETE')
    <button class="btn btn-danger">Delete</button>
  </form>
</div>

{{-- ─── Tabla de reportes ──────────────────────────────────────────── --}}
<table class="table table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Reporter</th>
      <th>Reason</th>
      <th>Details</th>
      <th>Date</th>
    </tr>
  </thead>

  <tbody>
    @foreach($reports as $i => $r)
      <tr>
        <td>{{ $i + 1 }}</td>

        {{-- Enlace al perfil del usuario reportante --}}
        <td>
          <a href="{{ route($super . 'admin.users.show', $r->reporter_id) }}"
             class="text-decoration-none">
            {{ $r->reporter->name }}
          </a>
          ({{ $r->reporter->email }})
        </td>

        <td>{{ $r->reason }}</td>
        <td>{{ $r->details }}</td>
        <td>{{ $r->created_at->format('d M Y H:i') }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
