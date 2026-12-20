
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="container">
    <h2>Login</h2>

    @include('partials.errors')

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div>
            <label>Email:</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <br>

        <div>
            <label>Password:</label>
            <input
                type="password"
                name="password"
                required
            >
        </div>

        <br>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>
</div>

@endsection
