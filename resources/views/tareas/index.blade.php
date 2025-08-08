@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Listado de Tareas</h1>
    <a href="{{ route('tareas.create') }}" class="btn btn-primary mb-3">Nueva Tarea</a>

    <ul class="list-group">
        @forelse ($tareas as $tarea)
            <li class="list-group-item">
                <strong>{{ $tarea['titulo'] }}</strong> - Estado: {{ $tarea['estado'] }}
            </li>
        @empty
            <li class="list-group-item">No hay tareas registradas.</li>
        @endforelse
    </ul>
</div>
@endsection