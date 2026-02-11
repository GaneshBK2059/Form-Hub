@extends('adminlte::page')

@section('title', 'Login')

@section('content_header')
    <h1>Login</h1>
@stop

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Sign in to your account</h3>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="card-body">

                    {{-- Email --}}
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            required
                            autofocus
                        >
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required
                        >
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="form-group form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                </div>

                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">
                        Login
                    </button>
                </div>
            </form>
        </div>

        {{-- Forgot password --}}
        @if (Route::has('password.request'))
            <div class="text-center mt-2">
                <a href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            </div>
        @endif

    </div>
</div>
@stop
