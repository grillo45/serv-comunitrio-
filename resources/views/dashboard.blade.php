@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    {{-- Revisa si el usuario autenticado tiene el rol de 'admin' --}}
    @role('admin')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Bienvenido</h3>
                    </div>
                    <div class="card-body">
                        <p>Hola, estás dentro del panel de control de AdminLTE. ¡El sistema está funcionando!</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <p>No tienes permiso para ver este contenido.</p>
    @endrole
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
