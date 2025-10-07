@extends('layouts.app')

@section('content')
<div class="card">
  <h2>Requests</h2>
  <p><a href="{{ route('requests.create') }}" class="btn">New Request</a></p>

  <table class="table">
    <thead><tr><th>Title</th><th>Owner</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      @forelse($requests as $r)
        <tr>
          <td>{{ $r['title'] }}</td>
          <td>{{ $r['owner_name'] }}</td>
          <td>{{ $r['status'] }}</td>
          <td>
            <a href="{{ route('requests.show', $r['id']) }}">View</a>
            @php $user = session('user'); @endphp
            @if($user && ($user['role'] === 'admin' || $r['owner_email']===$user['email']))
              <form style="display:inline" method="POST" action="{{ route('requests.delete', $r['id']) }}">
                @csrf
                <button class="link-delete" onclick="return confirm('Delete?')">Delete</button>
              </form>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="4">No requests found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
