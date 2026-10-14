@extends('layouts.panel')

@section('titulo', 'Editar tipo de clase')

@section('contenido')
    <h1 class="titulo text-5xl">Editar tipo de clase</h1>
    <p class="text-suave -mt-4">{{ $clase->nombre }}</p>
    <div class="franja"></div>

    @include('clases.tipos._form', ['accion' => route('clases.tipos.update', $clase)])
@endsection
