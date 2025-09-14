@extends('admin.layouts.master')
@section('main-content')
@php
  $super = auth('super_admin')->check() ? 'super.' : '';
@endphp
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6"><h1>Event</h1></div>
    </div>
  </div>
</div>
@if (session('success'))
  <div class="col-sm-12">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
  </div>
@endif

<section class="content">
  <div class="container-fluid">
    <div class="card card-primary">
      <div class="card-header"><h3 class="card-title">Update Event</h3></div>
      <div class="card-body">
        <form action="{{ route($super.'admin.events.update', $event->id) }}"
              method="POST"
              enctype="multipart/form-data">
          @csrf @method('PUT')

          {{-- Select User: ahora muestra Nombre Apellido (email) --}}
          <div class="form-group">
            <label for="user_id">Select User</label>
            <select id="user_id"
                    name="user_id"
                    class="form-control @error('user_id') is-invalid @enderror"
                    required>
              <option value="">-- Select User --</option>
              @foreach($users as $u)
                <option value="{{ $u->id }}"
                        {{ old('user_id', $event->user_id)==$u->id ? 'selected':'' }}>
                  {{ $u->fname }} {{ $u->lname }} ({{ $u->email }})
                </option>
              @endforeach
            </select>
            @error('user_id')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          {{-- Title --}}
          <div class="form-group">
            <label for="title">Title</label>
            <input id="title" type="text"
                   name="title"
                   class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $event->title) }}"
                   required>
            @error('title')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          {{-- Event Start / End --}}
          <div class="form-group">
            <label for="start_date_time">Event Start Date/Time</label>
            <input id="start_date_time" type="datetime-local"
                   name="event_start_date_time"
                   class="form-control @error('event_start_date_time') is-invalid @enderror"
                   value="{{ old('event_start_date_time', $event->event_start_date_time) }}"
                   required>
            @error('event_start_date_time')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>
          <div class="form-group">
            <label for="end_date_time">Event End Date/Time</label>
            <input id="end_date_time" type="datetime-local"
                   name="event_end_date_time"
                   class="form-control @error('event_end_date_time') is-invalid @enderror"
                   value="{{ old('event_end_date_time', $event->event_end_date_time) }}"
                   required>
            @error('event_end_date_time')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          {{-- Location (mantengo tu search-container original) --}}
          {{-- Location --}}
<div class="form-group">
  <label for="location_id">{{ __('Location') }}</label>
  <select id="location_id"
          name="location_id"
          class="form-control select2 @error('location_id') is-invalid @enderror"
          style="width: 100%;"
          required>
    <option value="">-- Select a City --</option>
    @foreach($cities as $city)
      <option value="{{ $city->id }}"
              {{ old('location_id', $event->location_id)==$city->id ? 'selected' : '' }}>
        {{ $city->city }}
      </option>
    @endforeach
  </select>
  @error('location_id')
    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
  @enderror
</div>

{{-- Y al final, inicializa Select2 --}}
@push('scripts')
<script>
  $(document).ready(function(){
    $('#location_id').select2({
      placeholder: "-- Select a City --",
      allowClear: true,
      width: '100%'
    });
  });
</script>
@endpush


          {{-- Age --}}
          <div class="form-group">
            <label for="age">{{ __('Age') }}</label>
            <input id="age" type="text"
       name="age"
       class="form-control @error('age') is-invalid @enderror"
       value="{{ old('age', $event->age) }}"
       placeholder="Ej. 18 o 18-25">

            @error('age')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          {{-- Price --}}
          <div class="form-group">
            <label for="price">Price</label>
            <input id="price" type="text"
       name="price"
       class="form-control @error('price') is-invalid @enderror"
       value="{{ old('price', $event->price) }}"
       placeholder="Ej. 0 o 10-15">

            @error('price')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          {{-- Where --}}
          <div class="form-group">
            <label for="where">Where</label>
            <input id="where" type="text"
                   name="where"
                   class="form-control @error('where') is-invalid @enderror"
                   value="{{ old('where', $event->where) }}">
            @error('where')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          {{-- Max People --}}
          <div class="form-group">
  <label for="max_people">{{ __('Max People') }}</label>
  <input id="max_people"
         type="number"
         min="1"
         name="max_people"
         class="form-control @error('max_people') is-invalid @enderror"
         value="{{ old('max_people', $event->max_people) }}"
         required>
  @error('max_people')
    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
  @enderror
</div>


          {{-- Images --}}
          <div class="form-group">
            <label for="image">Images</label>
            <input id="image" type="file"
                   name="images[]"
                   class="form-control-file @error('images') is-invalid @enderror"
                   multiple>
            @error('images')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          {{-- Status --}}
          <div class="form-group">
            <label for="status">Status</label>
            <select id="status"
                    name="status"
                    class="form-control @error('status') is-invalid @enderror">
              <option value="1" {{ $event->status==1?'selected':'' }}>Active</option>
              <option value="0" {{ $event->status==0?'selected':'' }}>Inactive</option>
            </select>
            @error('status')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          <button type="submit" class="btn btn-primary">Update Event</button>
        </form>

        {{-- Galería de Imágenes existentes --}}
        <div class="row mt-3">
          @foreach($event->imgs as $image)
            <div class="col-md-2">
              <div class="card mb-2 shadow-sm">
                <img src="{{ 'https://activit.me/public/' . $image->image_path }}"
                     class="card-img-top" alt="...">
                <div class="card-body">
                  <p class="card-text">{{ $image->image_path }}</p>
                </div>
                <form action="{{ route('super.admin.delete.event.img', $image->id) }}"
                      method="POST">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm w-100">
                    Remove
                  </button>
                </form>
              </div>
            </div>
          @endforeach
        </div>

      </div>
    </div>
  </div>
</section>
@endsection
