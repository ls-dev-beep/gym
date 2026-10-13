@extends('layouts.panel')

@section('titulo', 'Nuevo socio')

@section('contenido')
    <h1 class="titulo text-5xl">Nuevo socio</h1>
    <div class="franja"></div>

    @include('socios._form', ['accion' => route('socios.store')])
@endsection
