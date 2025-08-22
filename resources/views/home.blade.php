@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <p>Bienvenido al sistema.</p>
@stop

@section('css')
    {{-- Agrega hojas de estilo adicionales aquí --}}
@stop

@section('js')
    <script> console.log("Hola, estoy usando el paquete Laravel-AdminLTE!"); </script>
@stop