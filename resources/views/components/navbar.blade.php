<nav class="navbar">
  <div class="brand"><a href="{{ route('home') }}">CampusCare</a></div>
  <div class="links">
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('announcements') }}">Announcements</a>
    @php $user = session('user'); @endphp
    @if($user)
      <a href="{{ route('dashboard') }}">Dashboard</a>
      <a href="{{ route('requests.index') }}">Requests</a>

      @if($user['role'] === 'admin')
        <a href="{{ route('admin.requests') }}">Admin Requests</a>
        <a href="{{ route('admin.announcements') }}">Manage Announcements</a>
      @endif

      <span class="nav-user">Hi, {{ $user['name'] }} ({{ $user['role'] }})</span>
      <a href="{{ route('logout') }}">Logout</a>
    @else
      <a href="{{ route('login.form') }}">Login</a>
      <a href="{{ route('register.form') }}">Register</a>
    @endif
  </div>
</nav>
