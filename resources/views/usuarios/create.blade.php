@extends('layouts.panel')

@section('titulo', 'Nuevo usuario')

@section('contenido')
    <h1 class="titulo text-5xl">Nuevo usuario</h1>
    <div class="franja"></div>

    @include('usuarios._form', ['accion' => route('usuarios.store')])
@endsection
