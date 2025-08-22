@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

{{-- Importa la fuente Orbitron y el estilo robótico --}}
@push('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Orbitron', sans-serif;
            /* Patrón de fondo hexagonal */
            background-color: #0d0f1a;
            --bg-pattern: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231f242e'%3E%3Cpath d='M40 0H20L0 20v20h20l20-20zM20 2v17.4L37.4 20H20V2zm18 18l-1.4-1.4L20 37.4V38h17.4z' fill-rule='nonzero'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            background-image: var(--bg-pattern);
            background-size: 40px 40px;
        }
        .login-page, .register-page, .lockscreen {
            background-color: #0d0f1a !important; /* Asegura el color de fondo */
        }
        .login-box, .register-box {
            border: 1px solid #1f242e; /* Borde más oscuro */
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2); /* Sombra de neón */
            background: rgba(13, 15, 26, 0.7) !important; /* Fondo del formulario semi-transparente */
            backdrop-filter: blur(10px);
        }
        .card-header, .card-body {
            background: transparent !important;
            border: none;
        }
        .form-control, .form-control:focus {
            background-color: #1f242e !important;
            border-color: #2a3040;
            color: #fff;
        }
        .btn-primary {
            background-color: #008080 !important; /* Color turquesa/cian */
            border-color: #008080 !important;
        }
        .btn-primary:hover {
            background-color: #009999 !important;
            border-color: #009999 !important;
        }
        a {
            color: #00ffff; /* Enlaces color cian */
        }
    </style>
@endpush

@section('auth_header')
    <div class="text-center">
        <h1 class="text-3xl text-white font-bold tracking-widest">
            <i class="fas fa-robot"></i>
            AdminLTE
        </h1>
        <p class="text-gray-400 mt-2">Iniciar sesión</p>
    </div>
@endsection

@section('auth_body')
    <form action="{{ route('login') }}" method="post">
        @csrf

        {{-- Campo de nombre de usuario --}}
        <div class="input-group mb-3">
            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                   value="{{ old('username') }}" placeholder="Usuario" autofocus>

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user {{ config('adminlte.classes_auth_icon', '') }}"></span>
                </div>
            </div>

            @error('username')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Campo de contraseña --}}
        <div class="input-group mb-3">
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                   placeholder="{{ __('adminlte::adminlte.password') }}">

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock {{ config('adminlte.classes_auth_icon', '') }}"></span>
                </div>
            </div>

            @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="row">
            <div class="col-7">
                <div class="icheck-primary">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">
                        {{ __('adminlte::adminlte.remember_me') }}
                    </label>
                </div>
            </div>
            <div class="col-5">
                <button type=submit class="btn btn-block {{ config('adminlte.classes_auth_btn', 'btn-flat btn-primary') }}">
                    <span class="fas fa-sign-in-alt"></span>
                    {{ __('adminlte::adminlte.sign_in') }}
                </button>
            </div>
        </div>
    </form>
@endsection

@section('auth_footer')
    {{-- Password reset link --}}
    @if (Route::has('password.request'))
        <p class="my-0">
            <a href="{{ route('password.request') }}">
                {{ __('adminlte::adminlte.i_forgot_my_password') }}
            </a>
        </p>
    @endif

    {{-- Register link --}}
    @if (Route::has('register'))
        <p class="my-0">
            <a href="{{ route('register') }}">
                {{ __('adminlte::adminlte.register_a_new_membership') }}
            </a>
        </p>
    @endif
@endsection
