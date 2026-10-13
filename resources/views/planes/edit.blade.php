@extends('layouts.panel')

@section('titulo', 'Editar plan')

@section('contenido')
    <h1 class="titulo text-5xl">Editar plan</h1>
    <p class="text-suave -mt-4">Los cambios de precio o duración no afectan a las membresías ya asignadas.</p>
    <div class="franja"></div>

    @include('planes._form', ['accion' => route('planes.update', $plan)])
@endsection
