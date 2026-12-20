@extends('layouts.app')

@section('title', 'Login')

@section('content')
<h1>Login</h1>

@include('partials.errors')

<form action="{{ route('login') }}" method="POST">
    @csrf

    <div>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
    </div>

    <br>

    <div>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required>
    </div>

    <br>

    <button type="submit">Login</button>
</form>
@endsection
