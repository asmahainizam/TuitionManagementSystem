@extends('layouts.app')

@section('content')


    <div class="logo-center">
        <img src="{{ asset('images/tuitionlogo.png') }}" alt="Logo">
    </div>
    
    <div class="login-form">
        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <input type="email" name="email" placeholder="Email" required><br><br>

            <input type="password" name="password" placeholder="Password"required><br>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Forgot your password?</a>
            @endif

            <button type="submit">Login</button>
        </form>
    </div>

    <div class="register-here">
        <p>
            Don't have an account?
            <a href="{{ route('register') }}">Register here</a>
        </p>
    </div>
@endsection

