@extends('layouts.panel')

@section('titulo', 'Nuevo instructor')

@section('contenido')
    <h1 class="titulo text-5xl">Nuevo instructor</h1>
    <div class="franja"></div>

    @include('instructores._form', ['accion' => route('instructores.store')])
@endsection
