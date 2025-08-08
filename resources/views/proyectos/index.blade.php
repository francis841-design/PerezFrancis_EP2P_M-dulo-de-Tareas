@extends('layouts.app')

@section('content')
    <h1>Listado de Proyectos</h1>
    <a href="{{ route('proyectos.create') }}" class="btn btn-primary mb-3">Nuevo Proyecto</a>

    @if(count($proyectos) > 0)
        <ul class="list-group">
            @foreach($proyectos as $proyecto)
                <li class="list-group-item">{{ $proyecto }}</li>
            @endforeach
        </ul>
    @else
        <p>No hay proyectos registrados.</p>
    @endif
@endsection
