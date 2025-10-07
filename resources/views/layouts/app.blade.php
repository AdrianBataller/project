<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>CampusCare System</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  @include('components.navbar')

  <div class="container">
    @if(session('error'))
      <div class="alert error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="alert success">{{ session('success') }}</div>
    @endif

    @yield('content')
  </div>

  <footer class="footer">
    &copy; {{ date('Y') }} CampusCare System
  </footer>
</body>
</html>
