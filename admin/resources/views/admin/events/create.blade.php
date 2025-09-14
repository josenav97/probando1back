@extends('admin.layouts.master')
@section('main-content')
@php
$super = auth('super_admin')->check() ? 'super.' : '';
@endphp

<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Event</h1>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->
@if (session('success'))
<div class="col-sm-12">
    <div class="alert  alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
</div>
@endif
<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">{{ isset($user) ? (isset($show) ? 'Show' : 'Update') : 'Create' }}
                    Event</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <div class="card-body">
                <form action="{{ route($super.'admin.events.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="user_id">{{ __('Select User') }}</label>
                        <select id="user_id" class="form-control @error('user_id') is-invalid @enderror" name="user_id" autofocus required>
                            <option value="">Select User</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->fname }}</option>
                            @endforeach
                        </select>
                        @error('user_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="title">Title</label>
                        <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}" autocomplete="title">
                        @error('title')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="start_date_time">{{ __('Event Start Date/Time') }}</label>
                        <input id="start_date_time" type="datetime-local" class="form-control @error('event_start_date_time') is-invalid @enderror" name="event_start_date_time" value="{{ old('event_start_date_time') }}" autocomplete="event_start_date_time" autofocus>
                        @error('event_start_date_time')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date_time">{{ __('Event End Date/Time') }}</label>
                        <input id="end_date_time" type="datetime-local" class="form-control @error('event_end_date_time') is-invalid @enderror" name="event_end_date_time" value="{{ old('event_end_date_time') }}" autocomplete="event_end_date_time" autofocus>
                        @error('event_end_date_time')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

<div class="form-group">
                        <label for="location_id">{{ __('Location') }}</label>
                        <select id="location_id" name="location_id" class="form-control select2 @error('location_id') is-invalid @enderror">
                            <option value="">Select a City</option>
                            @foreach ($cities as $city)
                            <option value="{{ $city->id }}" {{ old('location_id') == $city->id ? 'selected' : '' }}>
                                {{ $city->city }}
                            </option>
                            @endforeach
                        </select>
                        @error('location_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>



                    <div class="form-group">
                        <label for="age">{{ __('Age') }}</label>
                        <input id="age" type="number" min="15" max="99" class="form-control @error('age') is-invalid @enderror" name="age" value="{{ old('age') }}" required>
                        @error('age')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="price">Price</label>
                        <input id="price" type="number" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price') }}" autocomplete="price">
                        @error('price')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="where">Where</label>
                        <input id="where" type="text" class="form-control @error('where') is-invalid @enderror" name="where" value="{{ old('where') }}" autocomplete="where">
                        @error('where')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="max_people">{{ __('Max People') }}</label>
                        <select id="max_people" class="form-control @error('max_people') is-invalid @enderror" name="max_people">
                            <option value="">Select Max people</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                            <option value="13">13</option>
                            <option value="14">14</option>
                            <option value="16">16</option>
                            <option value="17">17</option>
                            <option value="18">18</option>
                            <option value="19">19</option>
                            <option value="20">20</option>
                            <option value="21">21</option>
                            <option value="22">22</option>
                        </select>
                        @error('max_people')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="image">Images</label>
                        <input id="image" type="file" class="form-control-file" name="images[]" multiple>
                        @error('images')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">{{ __('Status') }}</label>
                        <select id="status" class="form-control @error('status') is-invalid @enderror" name="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        @error('status')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Create Event</button>
                </form>
            </div>

        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('#search_location').on('keyup', function () {
        let query = $(this).val();
        if (query.length < 2) {
            $('#locationSuggestions').fadeOut();
            return;
        }

        $.ajax({
            url: "{{ route('cities.search') }}",
            type: "GET",
            data: { query: query },
            success: function (data) {
                let suggestions = '';
                data.forEach(function (city) {
                    suggestions += `<a href="#" class="list-group-item list-group-item-action location-item" data-id="${city.id}">${city.city}</a>`;
                });

                $('#locationSuggestions').html(suggestions).fadeIn();
            }
        });
    });

    // Al hacer clic en una ciudad, se llena el input y se ocultan las sugerencias
    $(document).on('click', '.location-item', function (e) {
        e.preventDefault();
        let cityName = $(this).text();
        let cityId = $(this).data('id');

        $('#search_location').val(cityName);
        $('#location_id').val(cityId);
        $('#locationSuggestions').fadeOut();
    });

    // Ocultar el dropdown si se hace clic fuera
    $(document).click(function (e) {
        if (!$(e.target).closest('#search_location, #locationSuggestions').length) {
            $('#locationSuggestions').fadeOut();
        }
    });
});
</script>



<!-- /.content -->
@endsection