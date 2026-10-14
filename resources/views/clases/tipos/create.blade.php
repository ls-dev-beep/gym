@extends('layouts.panel')

@section('titulo', 'Nuevo tipo de clase')

@section('contenido')
    <h1 class="titulo text-5xl">Nuevo tipo de clase</h1>
    <div class="franja"></div>

    @include('clases.tipos._form', ['accion' => route('clases.tipos.store')])
@endsection
