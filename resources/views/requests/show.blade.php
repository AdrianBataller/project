@extends('layouts.app')

@section('content')
<div class="card">
  <h2>Request Details</h2>
  <p><strong>Title:</strong> {{ $r['title'] }}</p>
  <p><strong>Description:</strong> {{ $r['description'] }}</p>
  <p><strong>Status:</strong> {{ $r['status'] }}</p>
  <p><strong>Owner:</strong> {{ $r['owner_name'] }}</p>
  <p><strong>Notes:</strong> {{ $r['notes'] }}</p>
  <a href="{{ url()->previous() }}" class="btn secondary">Back</a>
</div>
@endsection
