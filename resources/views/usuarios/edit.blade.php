@extends('layouts.panel')

@section('titulo', 'Editar usuario')

@section('contenido')
    <h1 class="titulo text-5xl">Editar usuario</h1>
    <p class="text-suave -mt-4">{{ $usuario->correo }}</p>
    <div class="franja"></div>

    @include('usuarios._form', ['accion' => route('usuarios.update', $usuario)])
@endsection
