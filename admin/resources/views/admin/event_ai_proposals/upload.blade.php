@extends('admin.layouts.master')
@section('main-content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Subir actividades por IA</h1>
            </div>
        </div>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="container-fluid">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Pegar prompt generado por ChatGPT</h3>
        </div>

        <form action="{{ route('super.admin.event_ai_proposals.store') }}" method="POST">


            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="prompt">Texto del prompt (puedes pegar muchas actividades)</label>
                    <textarea name="prompt" id="prompt" rows="12" class="form-control @error('prompt') is-invalid @enderror" placeholder="[ACTIVITY 1]..."></textarea>
                    @error('prompt')
                        <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-success">Procesar actividades</button>
               <a href="{{ route('super.admin.event_ai_proposals.index') }}" class="btn btn-secondary float-right">Ver propuestas</a>


            </div>
        </form>
    </div>
</div>

@endsection
