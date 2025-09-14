@extends('admin.layouts.master')
@section('main-content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Propuestas de actividades por IA</h1>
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

@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="container-fluid">
    {{-- BOTONES --}}
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('super.admin.event_ai_proposals.upload') }}" class="btn btn-primary">Subir nuevo prompt</a>
       <button type="button" class="btn btn-danger mb-3" onclick="deleteSelected()">Eliminar seleccionados</button>

    </div>

    {{-- TABLA DE PROPUESTAS --}}
    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="select-all"></th>
                        <th>Título</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Edad</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proposals as $proposal)
                        <tr>
                            <td><input type="checkbox" name="selected[]" value="{{ $proposal->id }}"></td>
                            <td>{{ $proposal->title }}</td>
                            <td>{{ $proposal->event_start_date_time }}</td>
                            <td>{{ $proposal->event_end_date_time }}</td>
                            <td>{{ $proposal->age }}</td>
                            <td>{{ $proposal->price }}</td>
                            <td>
                                <a href="{{ route('super.admin.event_ai_proposals.edit', $proposal->id) }}" class="btn btn-sm btn-info">Revisar</a>
                                <form action="{{ route('super.admin.event_ai_proposals.destroy', $proposal->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta propuesta?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No hay propuestas pendientes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    // ✅ Marcar/desmarcar todos los checkboxes
    const selectAll = document.getElementById('select-all');
    if (selectAll) {
        selectAll.onclick = function () {
            const checkboxes = document.querySelectorAll('input[name="selected[]"]');
            checkboxes.forEach(cb => cb.checked = this.checked);
        };
    }

    // ✅ Hacer global la función de eliminar
    window.deleteSelected = async function () {
        const selected = document.querySelectorAll('input[name="selected[]"]:checked');
        if (selected.length === 0) {
            alert('No hay propuestas seleccionadas.');
            return;
        }

        if (!confirm('¿Eliminar las propuestas seleccionadas?')) return;

        for (const input of selected) {
            const id = input.value;
            try {
                await fetch(`/super/admin/event-ai/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: '_method=DELETE'
                });
            } catch (error) {
                console.error(`Error eliminando la propuesta ID ${id}:`, error);
            }
        }

        location.reload();
    };

});
</script>
@endpush

