@extends('admin.layouts.master')
@section('main-content')

<style>
    .gallery-image {
        height: 180px;
        object-fit: cover;
        border-radius: 6px 6px 0 0;
    }

    .card-body {
        text-align: center;
    }

    .card-title {
        font-size: 0.9rem;
        color: #7c7c7c;
    }
</style>

<div class="container mt-4">
    <h2 class="mb-4">Active Gallery</h2>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Upload Form -->
    <form action="{{ route('super.admin.active-gallery.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        <div class="form-group mb-2">
            <label for="images">Upload Images</label>
            <input type="file" id="images" name="images[]" class="form-control" multiple>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>

    <!-- Gallery Grid -->
    <div class="row">
        @forelse ($galleryImages as $image)
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card mb-4 shadow-sm">
                <img src="{{ asset($image->image_path) }}" class="gallery-image w-100" alt="Gallery Image">
                <div class="card-body">
                    <form action="{{ route('super.admin.active-gallery.destroy', $image->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p class="text-muted text-center">No images in the gallery.</p>
        </div>
        @endforelse
    </div>
</div>

@endsection
