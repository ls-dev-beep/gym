@extends('layouts.panel')
@section('titulo', 'Nuevo producto')
@section('content')
@include('productos._form', ['producto' => $producto])
@endsection