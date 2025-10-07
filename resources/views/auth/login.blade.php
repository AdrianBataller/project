@extends('layouts.app')

@section('content')
<div class="form-container">
    <h2>Login</h2>
    <form action="{{ url('/dashboard') }}" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-primary">Login</button>
    </form>
    <p class="form-note">Don’t have an account? <a href="{{ url('/register') }}">Register here</a></p>
</div>
@endsection
