@extends('admin.layouts.master')
@section('main-content')
<style>
  svg {
    height: 25px;
  }
</style>
<!-- Content Header -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Cities</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item">
            <a href="{{ route('super.admin.cities.create') }}" class="btn btn-success">Create City</a>
          </li>
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- Display Errors -->
@if($errors->any())
<div class="alert alert-danger">
  <ul>
    @foreach($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

<!-- Main content -->
<section class="content">
  <div class="card">
    <div class="card-body">
      <div class="container mt-3">
        <form action="{{ route('super.admin.cities.search') }}" method="POST">
          @csrf
          <div class="form-group row">
            <label for="name" class="col-sm-2 col-form-label">Name:</label>
            <div class="col-sm-10">
              <input type="text" name="name" class="form-control" placeholder="Cities Name" value="{{ $data['name']??''}}">
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-10 offset-sm-2">
              <button type="submit" class="btn btn-primary">Search</button>
              <button type="button" class="btn btn-secondary" onclick="resetSearch()">Reset</button>

            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($cities as $key => $city)
          <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $city->city }}</td>
            <td>
              <a class="btn btn-info btn-sm" href="{{ route('super.admin.cities.edit', $city->id) }}">
                <i class="fas fa-pencil-alt"></i> Edit
              </a>
              <form action="{{ route('super.admin.cities.destroy', $city->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this city?')">
                  <i class="fas fa-trash-alt"></i> Delete
                </button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      <div class="mt-2">
        @if (!isset($search) && $cities)
        {{ $cities->links() }}
        @endif
      </div>
    </div>
  </div>
</section>
<script>
  function resetSearch() {
    window.location.href = "{{ route('super.admin.cities.index') }}";
  }
</script>
@endsection