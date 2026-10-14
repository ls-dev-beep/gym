@extends('layouts.panel')
@section('titulo', 'Nuevo producto')
@section('contenido')
@include('productos._form', ['producto' => $producto])
@endsection
