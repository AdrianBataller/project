@extends('layouts.app')

@section('content')
<div class="card">
  <h2>Admin - Review Requests</h2>

  <table class="table">
    <thead><tr><th>Title</th><th>Owner</th><th>Status</th><th>Notes</th><th>Action</th></tr></thead>
    <tbody>
      @forelse($requests as $r)
        <tr>
          <td>{{ $r['title'] }}</td>
          <td>{{ $r['owner_name'] }}</td>
          <td>{{ $r['status'] }}</td>
          <td>{{ $r['notes'] }}</td>
          <td>
            <form method="POST" action="{{ route('admin.requests.update', $r['id']) }}">
              @csrf
              <select name="status">
                <option {{ $r['status']=='Pending'?'selected':'' }}>Pending</option>
                <option {{ $r['status']=='In Progress'?'selected':'' }}>In Progress</option>
                <option {{ $r['status']=='Completed'?'selected':'' }}>Completed</option>
                <option {{ $r['status']=='Rejected'?'selected':'' }}>Rejected</option>
              </select>
              <input name="note" placeholder="Note" value="{{ $r['notes'] }}">
              <button class="btn">Update</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="5">No requests.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
