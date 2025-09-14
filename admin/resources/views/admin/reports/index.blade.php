{{-- resources/views/admin/reports/index.blade.php --}}
@extends('admin.layouts.master')

@section('main-content')
@php
    /*  prefijo para rutas “super.admin.” cuando el usuario es super‑admin  */
    $super = auth('super_admin')->check() ? 'super.' : '';
@endphp

<h1 class="mb-3">Reports</h1>

<table class="table table-bordered table-striped">
  <thead class="table-light">
    <tr>
      <th>#</th>
      <th>Event</th>
      <th>User</th>
      <th>Location</th>
      <th>Reports</th>
      <th>Action</th>
    </tr>
  </thead>

  <tbody>
    @foreach($events as $k => $row)
      <tr>
        <td>{{ $k + 1 }}</td>

        {{-- título del evento enlazado a la vista “show” --}}
        <td>
          <a href="{{ route($super . 'admin.events.show', $row->event_id) }}"
             class="text-decoration-none">
            {{ $row->event->title }}
          </a>
        </td>

        <td>{{ $row->event->user->name     ?? '—' }}</td>
        <td>{{ $row->event->location->city ?? '—' }}</td>

        <td>
          <span class="badge bg-danger">{{ $row->total }}</span>
        </td>

        <td>
          <a href="{{ route('super.admin.reports.show', $row->event_id) }}"
             class="btn btn-sm btn-primary">
            View
          </a>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
