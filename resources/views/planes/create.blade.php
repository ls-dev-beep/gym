@extends('layouts.panel')

@section('titulo', 'Nuevo plan')

@section('contenido')
    <h1 class="titulo text-5xl">Nuevo plan</h1>
    <div class="franja"></div>

    @include('planes._form', ['accion' => route('planes.store')])
@endsection
