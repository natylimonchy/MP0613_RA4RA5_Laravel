@extends('layouts.master')

@section('header')
    @parent
@endsection

@section('content')
    <h1>{{ $title }}</h1>
    <p>Total de películas: {{ $total }}</p>
@endsection

@section('footer')
    @parent
@endsection