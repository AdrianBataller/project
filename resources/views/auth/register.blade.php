@extends('layouts.app')

@section('content')
<div class="form-container">
    <h2>Create Account</h2>
    <form action="{{ url('/register') }}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
        <button type="submit" class="btn-primary">Register</button>
    </form>
    <p class="form-note">Already have an account? <a href="{{ url('/login') }}">Login here</a></p>
</div>
@endsection
