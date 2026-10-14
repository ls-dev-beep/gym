@extends('layouts.panel')
@section('titulo', 'Editar producto')
@section('contenido')
@include('productos._form', ['producto' => $producto])
@endsection
