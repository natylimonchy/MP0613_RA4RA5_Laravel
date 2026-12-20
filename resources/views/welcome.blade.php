@extends('layouts.master')

@section('header')
    @parent
@endsection

@section('content')

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">Lista de Peliculas</div>
                <div class="list-group list-group-flush">
                    <a href=/filmout/oldFilms class="list-group-item list-group-item-action">Pelis antiguas</a>
                    <a href=/filmout/newFilms class="list-group-item list-group-item-action">Pelis nuevas</a>
                    <a href=/filmout/films class="list-group-item list-group-item-action">Pelis</a>
                    <a href=/filmout/year class="list-group-item list-group-item-action">Pelis por año</a>
                    <a href=/filmout/genre class="list-group-item list-group-item-action">Pelis por genero</a>
                    <a href=/filmout/sortFilms class="list-group-item list-group-item-action">Pelis de nuevas a antiguas</a>
                    <a href=/filmout/countFilms class="list-group-item list-group-item-action">Contador de pelis</a>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">Añadir Pelicula</div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                {{ $error }}
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('createFilm') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Nombre</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Año</label>
                            <input type="number" name="year" class="form-control" value="{{ old('year') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Genero</label>
                            <input type="text" name="genre" class="form-control" value="{{ old('genre') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Pais</label>
                            <input type="text" name="country" class="form-control" value="{{ old('country') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Duración</label>
                            <input type="number" name="duration" class="form-control" value="{{ old('duration') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Imagen URL</label>
                            <input type="text" name="img_url" class="form-control" value="{{ old('img_url') }}" required>
                        </div>
                        <button type="submit" class="btn btn-enviar">Enviar</button>
                    </form>

                </div>
            </div>
        </div>

    </div>

@endsection