@extends('admin.layouts.master')
@section('main-content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Revisar propuesta: {{ $proposal->title }}</h1>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <form method="POST" action="{{ route('super.admin.event_ai_proposals.approve', $proposal->id) }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="user_id">Seleccionar creador</label>
            <select id="user_id" name="user_id" class="form-control" required>
                <option value="">-- Elige un usuario --</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->fname }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="title">Título</label>
            <input type="text" class="form-control" name="title" value="{{ $proposal->title }}" required>
        </div>

        <div class="form-group">
            <label for="description">Descripción</label>
            <textarea name="description" class="form-control" rows="3">{{ $proposal->description }}</textarea>
        </div>

        <div class="form-group">
            <label for="where">Dirección exacta</label>
            <input type="text" class="form-control" name="where" value="{{ $proposal->where }}">
        </div>

        <div class="form-group">
            <label for="location_id">Ciudad</label>
            <select name="location_id" class="form-control" required>
                <option value="">-- Elige una ciudad --</option>
                @foreach ($locations as $city)
                    <option value="{{ $city->id }}" {{ $proposal->location_id == $city->id ? 'selected' : '' }}>
                        {{ $city->city }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="event_start_date_time">Fecha y hora de inicio</label>
            <input type="datetime-local" name="event_start_date_time" class="form-control"
                   value="{{ \Carbon\Carbon::parse($proposal->event_start_date_time)->format('Y-m-d\TH:i') }}" required>
        </div>

        <div class="form-group">
            <label for="event_end_date_time">Fecha y hora de fin</label>
            <input type="datetime-local" name="event_end_date_time" class="form-control"
                   value="{{ \Carbon\Carbon::parse($proposal->event_end_date_time)->format('Y-m-d\TH:i') }}" required>
        </div>

        <div class="form-group">
            <label for="age">Edad mínima o rango (ej. 16-30)</label>
            <input type="text" class="form-control" name="age" value="{{ $proposal->age ?? '' }}" placeholder="ej. 16-30 o 18">
        </div>
        
        <div class="form-group">
            <label for="price">Precio (ej. 5 o 5-10)</label>
            <input type="text" class="form-control" name="price" value="{{ $proposal->price ?? '' }}" placeholder="ej. 0 o 5-10">
        </div>  

        <div class="form-group">
            <label for="max_people">Máximo de personas</label>
            <input type="number" class="form-control" name="max_people" value="{{ $proposal->max_people ?? 10 }}" min="1">
        </div>

        <div class="form-group">
            <label for="images">Añadir imágenes nuevas</label>
            <input type="file" class="form-control-file" name="images[]" multiple>
        </div>

        @if ($proposal->images)
            <div class="form-group">
                <label>Imágenes ya incluidas</label>
                <div class="row">
                    @foreach ($proposal->images as $img)
                        <div class="col-md-3 mb-2">
                            <img src="{{ asset('storage/' . $img) }}" class="img-fluid rounded border" style="max-height: 150px;">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <button type="submit" class="btn btn-success">✅ Aprobar y publicar</button>
        <a href="{{ route('super.admin.event_ai_proposals.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

@endsection
