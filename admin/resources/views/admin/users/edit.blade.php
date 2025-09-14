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
                <h1>User</h1>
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
                <h3 class="card-title">Update User</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <div class="container m-2">
                <form method="POST" action="{{ route($super.'admin.users.update', $user->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="fname">{{ __('First Name') }}</label>
                        <input id="fname" type="text" class="form-control @error('fname') is-invalid @enderror" name="fname" value="{{ old('fname', $user->fname) }}" autocomplete="fname" autofocus>
                        @error('fname')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lname">{{ __('Last Name') }}</label>
                        <input id="lname" type="text" class="form-control @error('lname') is-invalid @enderror" name="lname" value="{{ old('lname', $user->lname) }}" autocomplete="lname" autofocus>
                        @error('lname')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">{{ __('Email') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" autocomplete="email">
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">{{ __('Phone') }}</label>
                        <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="phone">
                        @error('phone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                   {{-- ───── Vista previa de la foto actual ───── --}}
<div class="form-group">
  <label class="d-block">Current Profile Picture</label>
  @if($user->profile_pic)
    @php
      $url = 'https://activit.me/public/' . $user->profile_pic;
    @endphp
    <img src="{{ $url }}"
         alt="Profile Picture"
         class="img-thumbnail mb-2"
         style="max-width:150px;">
  @else
    <p class="text-muted">No profile picture uploaded.</p>
  @endif
</div>

{{-- ───── Subir / Sobrescribir ───── --}}
<div class="form-group">
  <label for="profile_pic">
    Upload New Profile Picture
    <br>
    <small class="text-muted">
      (Uploading a new file will replace the current one.)
    </small>
  </label>
  <input id="profile_pic"
         type="file"
         name="profile_pic"
         class="form-control-file @error('profile_pic') is-invalid @enderror">
  @error('profile_pic')
    <span class="invalid-feedback">{{ $message }}</span>
  @enderror
</div>


                    <div class="form-group">
                        <label for="search">{{ __('Location') }}</label>
                        <div class="search-container">
                            <input type="text" id="search" class="form-control @error('location_id') is-invalid @enderror" placeholder="Search..." autocomplete="location_id" name="location" value="{{ old('location',$user->location->city ?? '') }}">
                            <input type="hidden" id="location_id" name="location_id" value="{{ old('location_id') }}">
                            <div id="suggestions" class="list-group mt-2">
                            </div>
                        </div>
                        @error('location_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="age">{{ __('Age') }}</label>
                        <input id="age" type="number" min="15" max="99" class="form-control @error('age') is-invalid @enderror" name="age" required value="{{ old('age', $user->age) }}">
                        @error('age')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
                </form>
            </div>
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
@endsection