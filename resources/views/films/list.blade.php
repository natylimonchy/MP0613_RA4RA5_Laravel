@extends('layouts.master')

@section('title', $title)

@section('header')
    @parent
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>{{ $title }}</h2>
        <a href="{{ url('/') }}" class="btn btn-secondary">Volver</a>
    </div>

    @if (empty($films))
        <div class="alert alert-warning">No se ha encontrado ninguna película.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle bg-white shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Año</th>
                        <th>Género</th>
                        <th>País</th>
                        <th>Duración</th>
                        <th>Imagen</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($films as $film)
                        <tr>
                            <td>{{ $film['name'] }}</td>
                            <td>{{ $film['year'] }}</td>
                            <td>{{ $film['genre'] }}</td>
                            <td>{{ $film['country'] }}</td>
                            <td>{{ $film['duration'] }} min</td>
                            <td><img src="{{ $film['img_url'] }}" alt="{{ $film['name'] }}" width="80" class="rounded"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection

@section('footer')
    @parent
@endsection