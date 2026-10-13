@extends('layouts.panel')

@section('titulo', 'Editar socio')

@section('contenido')
    <h1 class="titulo text-5xl">Editar socio</h1>
    <p class="text-suave -mt-4">{{ $socio->codigo }} · {{ $socio->nombre }} {{ $socio->apellidos }}</p>
    <div class="franja"></div>

    @include('socios._form', ['accion' => route('socios.update', $socio)])
@endsection
