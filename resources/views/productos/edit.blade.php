@extends('layouts.panel')
@section('titulo', 'Editar producto')
@section('content')
@include('productos._form', ['producto' => $producto])
@endsection