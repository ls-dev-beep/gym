@extends('layouts.panel')

@section('titulo', 'Editar instructor')

@section('contenido')
    <h1 class="titulo text-5xl">Editar instructor</h1>
    <p class="text-suave -mt-4">{{ $instructor->nombre }} {{ $instructor->apellidos }}</p>
    <div class="franja"></div>

    @include('instructores._form', ['accion' => route('instructores.update', $instructor)])
@endsection
