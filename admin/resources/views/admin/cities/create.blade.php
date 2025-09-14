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
                <h1>{{ isset($city) ? 'Update City' : 'Create City' }}</h1>
            </div>
        </div>
    </div>
</div>

@if (session('success'))
<div class="col-sm-12">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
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
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">{{ isset($city) ? 'Update City' : 'Create City' }}</h3>
            </div>
            <div class="container m-2">
                <form method="POST" action="{{ isset($city) ? route($super.'admin.cities.update', $city->id) : route($super.'admin.cities.store') }}">
                    @csrf
                    @isset($city)
                    @method('PUT')
                    @endisset

                    <div class="form-group">
                        <label for="name">City Name</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $city->city ?? '') }}" required>
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">{{ isset($city) ? 'Update' : 'Submit' }}</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection