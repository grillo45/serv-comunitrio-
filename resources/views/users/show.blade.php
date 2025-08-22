@extends('adminlte::page')

@section('title', 'Ver Usuario')

@section('content_header')
    <h1>Detalles del Usuario</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Información del Usuario</h3>
                    <div class="card-tools">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">Volver a la Lista</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nombre:</label>
                        <p class="form-control-static">{{ $user->name }}</p>
                    </div>

                    <div class="form-group">
                        <label for="username">Usuario:</label>
                        <p class="form-control-static">{{ $user->username }}</p>
                    </div>

                    <div class="form-group">
                        <label for="roles">Roles:</label>
                        @if (!empty($user->getRoleNames()))
                            @foreach ($user->getRoleNames() as $v)
                                <span class="badge badge-success">{{ $v }}</span>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
