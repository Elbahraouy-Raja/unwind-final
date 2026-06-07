<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'UNWIND') — Wellness Platform</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=DM+Serif+Display&display=swap">
  <link rel="stylesheet" href="{{ asset('css/unwind.css') }}">
  @stack('styles')
</head>
<body>

<div class="uw-auth-page">
  @yield('content')
</div>

<footer style="position:fixed;bottom:1rem;left:0;right:0;text-align:center;font-size:.75rem;color:var(--muted);">
  Need immediate support? Contact your university's counseling services or call a crisis helpline.
</footer>

@stack('scripts')
</body>
</html>
