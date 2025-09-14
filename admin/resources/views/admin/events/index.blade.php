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
        <h1>Events</h1>
      </div>


      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item">
            @auth('super_admin')
              <a href="{{ route('super.admin.events.create') }}" class="btn btn-success">Create</a>
            @else
              @can('create-user')
                <a href="{{ route('admin.events.create') }}" class="btn btn-success">Create</a>
              @endcan
            @endauth
          </li>
        </ol>
      </div>
    </div>
  </div>
</section>

<style>
  svg { height: 25px; }
  .event-thumb {
    width: 50px; height: 50px;
    object-fit: cover;
    border-radius: 4px;
    margin-right: 4px;
    border: 1px solid #ced4da;
  }
  .pagination .page-item.disabled .page-link {
    pointer-events: none; opacity: .5;
  }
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
  <!-- Search card -->
  <div class="card mb-3">
    <div class="card-body">
      <form action="{{ route('super.admin.event.search') }}" method="GET" class="row g-3">
        @csrf
        <div class="col-md-3">
          <label for="title" class="form-label">Title:</label>
          <input type="text" id="title" name="title"
                 class="form-control"
                 placeholder="Enter event title"
                 value="{{ $data['title'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label for="start_datetime" class="form-label">Start Date/Time:</label>
          <input type="datetime-local" id="start_datetime" name="start_datetime"
                 class="form-control"
                 value="{{ $data['start_datetime'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label for="end_datetime" class="form-label">End Date/Time:</label>
          <input type="datetime-local" id="end_datetime" name="end_datetime"
                 class="form-control"
                 value="{{ $data['end_datetime'] ?? '' }}">
        </div>
        <div class="col-md-3">
          <label for="location" class="form-label">Location:</label>
          <div class="search-container">
            <input type="text" id="location" name="location"
                   class="form-control @error('location_id') is-invalid @enderror"
                   placeholder="Search..." autocomplete="off"
                   value="{{ $data['location'] ?? '' }}">
            <input type="hidden" id="location_id" name="location_id"
                   value="{{ $data['location_id'] ?? '' }}">
            <div id="suggestions" class="list-group mt-2" style="z-index:1;"></div>
          </div>
        </div>
        <div class="col-md-3">
          <label for="status" class="form-label">Status:</label>
          <select id="status" name="status" class="form-control">
            <option value="">Select Status</option>
            <option value="0" {{ ($data['status'] ?? '')==='0' ? 'selected' : '' }}>Inactive</option>
            <option value="1" {{ ($data['status'] ?? '')==='1' ? 'selected' : '' }}>Active</option>
          </select>
        </div>
        <div class="col-md-3 align-self-end">
          <button type="submit" class="btn btn-primary">Search</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Events table & bulk delete -->
  <div class="card">
    <div class="card-body p-0">
      <form id="bulkDeleteForm" action="{{ route('super.admin.events.bulkDelete') }}" method="POST">
        @csrf @method('DELETE')
        <table class="table table-bordered table-striped mb-0">
          <thead class="table-light">
            <tr>
              <th><input type="checkbox" id="selectAll"></th>
              <th style="width:1%">#</th>
              <th style="width:10%">Images</th>
              <th style="width:15%">Title</th>
              <th>Start / End</th>
              <th>Location</th>
              <th>Status</th>
              <th style="width:20%">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($events as $key => $event)
              <tr>
                <td><input type="checkbox" name="event_ids[]" value="{{ $event->id }}"></td>
                <td>{{ $key + 1 }}</td>
                <td>
                  <div class="d-flex">
                    @foreach($event->imgs as $img)
                      <img src="{{ 'https://activit.me/public/' . $img->image_path }}"
                           class="event-thumb" alt="thumb">
                    @endforeach
                  </div>
                </td>
                <td>{{ $event->title }}</td>
                <td>
                  {{ \Carbon\Carbon::parse($event->event_start_date_time)->format('d M Y H:i') }}<br>
                  {{ \Carbon\Carbon::parse($event->event_end_date_time)->format('d M Y H:i') }}
                </td>
                <td>{{ $event->location->city ?? '—' }}</td>
                <td>
                  @if($event->status)
                    <span class="badge bg-success">Active</span>
                  @else
                    <span class="badge bg-secondary">Inactive</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route($super.'admin.events.show', $event->id) }}"
                     class="btn btn-sm btn-secondary">View</a>
                  <a href="{{ route($super.'admin.events.edit', $event->id) }}"
                     class="btn btn-sm btn-info">Edit</a>
                  <form action="{{ route($super.'admin.events.destroy', $event->id) }}"
                        method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this event?')">
                      Delete
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div class="p-3">
          <button type="submit" class="btn btn-danger">Delete Selected</button>
        </div>
      </form>
    </div>

    <!-- Custom Pagination -->
    @if($events->lastPage() > 1)
      <div class="card-footer d-flex justify-content-between align-items-center">

        <ul class="pagination mb-0">
          <li class="page-item {{ $events->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $events->url(1) }}">« First</a>
          </li>
          <li class="page-item {{ $events->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $events->previousPageUrl() }}">‹ Prev</a>
          </li>
          @for($i = 1; $i <= $events->lastPage(); $i++)
            <li class="page-item {{ $events->currentPage()==$i ? 'active' : '' }}">
              <a class="page-link" href="{{ $events->url($i) }}">{{ $i }}</a>
            </li>
          @endfor
          <li class="page-item {{ $events->currentPage()==$events->lastPage() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $events->nextPageUrl() }}">Next ›</a>
          </li>
          <li class="page-item {{ $events->currentPage()==$events->lastPage() ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $events->url($events->lastPage()) }}">Last »</a>
          </li>
        </ul>

        <form method="GET" class="d-flex align-items-center">
          <label for="goto" class="me-2 mb-0">Page:</label>
          <input type="number" id="goto" name="page"
                 class="form-control form-control-sm me-2"
                 style="width:70px"
                 min="1" max="{{ $events->lastPage() }}"
                 value="{{ $events->currentPage() }}">
          <button type="submit" class="btn btn-sm btn-primary">Go</button>
        </form>

      </div>
    @endif

  </div>
</section>

<script>
  document.getElementById("selectAll").addEventListener("click", function(e){
    document.querySelectorAll('input[name="event_ids[]"]')
      .forEach(cb => cb.checked = e.target.checked);
  });
</script>
@endsection
