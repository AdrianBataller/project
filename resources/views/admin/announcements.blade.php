@extends('layouts.app')

@section('content')
<div class="card">
  <h2>Manage Announcements</h2>

  <form method="POST" action="{{ route('admin.announcements.store') }}" class="form-card">
    @csrf
    <label>Title</label>
    <input name="title" required>
    <label>Body</label>
    <textarea name="body" rows="4" required></textarea>
    <button class="btn">Post Announcement</button>
  </form>

  <h3>Existing</h3>
  @php $ann = session('announcements', []) @endphp
  @if(empty($ann)) <p>No announcements.</p> @else
    @foreach($ann as $a)
      <div class="announcement">
        <h4>{{ $a['title'] }}</h4>
        <p>{{ $a['body'] }}</p>
        <small>Posted by {{ $a['posted_by'] }} at {{ $a['created_at'] }}</small>
      </div>
    @endforeach
  @endif
</div>
@endsection
