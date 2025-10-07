@extends('layouts.app')

@section('content')
<div class="hero">
    <h1>Welcome to CampusCare System</h1>
    <p>Manage student data efficiently with an intuitive system.</p>
    <a href="{{ route('dashboard') }}" class="btn-primary">Go to Dashboard</a>
</div>
@endsection
