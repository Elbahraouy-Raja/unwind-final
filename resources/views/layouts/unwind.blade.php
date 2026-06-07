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

<div class="uw-layout">

  {{-- ── Sidebar ── --}}
  <aside class="uw-sidebar">
    <div class="uw-sidebar-logo">
      <div class="uw-logo">UN<span>WIND</span></div>
      <p style="font-size:.75rem;color:var(--muted);margin:.25rem 0 0;">Your safe space 🌿</p>
    </div>

    <nav class="uw-sidebar-nav">
      @if(auth()->check() && auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}"
           class="uw-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5h8V3H3v10.5ZM13 21h8V10h-8v11ZM3 21h8v-6H3v6ZM13 8h8V3h-8v5Z"/></svg>
          Admin Dashboard
        </a>

        <a href="{{ route('admin.stories') }}"
           class="uw-nav-item {{ request()->routeIs('admin.stories*') ? 'active' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
          Story Moderation
        </a>

        <div style="margin:.75rem 0 .35rem;padding:0 .9rem;font-size:.68rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);">Admin scope</div>
        <span class="uw-nav-item" style="color:var(--muted);cursor:default;opacity:.8;">Users, credits, buddy oversight</span>
      @elseif(auth()->check())
        <a href="{{ route('dashboard') }}"
           class="uw-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
          Dashboard
        </a>

        <a href="{{ route('mood.index') }}"
           class="uw-nav-item {{ request()->routeIs('mood.*') ? 'active' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          Mood Check-in
        </a>

        <a href="{{ route('actions.index') }}"
           class="uw-nav-item {{ request()->routeIs('actions.*') ? 'active' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          Actions
        </a>

        <a href="{{ route('stories.index') }}"
           class="uw-nav-item {{ request()->routeIs('stories.*') ? 'active' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
          Stories
        </a>

        <a href="{{ route('buddy.inbox') }}"
           class="uw-nav-item {{ request()->routeIs('buddy.*') ? 'active' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
          Buddy Chat
          @if(isset($unreadBuddyCount) && $unreadBuddyCount > 0)
            <span class="uw-badge uw-badge-primary" style="margin-left:auto;padding:.1rem .5rem;">{{ $unreadBuddyCount }}</span>
          @endif
        </a>
      @else
        <a href="{{ route('login') }}"
           class="uw-nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H3"/></svg>
          Sign in
        </a>

        <a href="{{ route('register') }}"
           class="uw-nav-item {{ request()->routeIs('register') ? 'active' : '' }}">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3M15 21v-1.5A4.5 4.5 0 0 0 10.5 15h-3A4.5 4.5 0 0 0 3 19.5V21m9-13.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
          Create account
        </a>
      @endif
    </nav>

    {{-- Bottom user row --}}
    <div style="border-top:1px solid var(--border);padding-top:1rem;margin-top:1rem;">
      @auth
        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
          <div class="uw-avatar" style="width:2.2rem;height:2.2rem;font-size:.85rem;">
            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
          </div>
          <div>
            <div style="font-size:.85rem;font-weight:500;color:var(--fg);">{{ auth()->user()->name ?? 'Anonymous' }}</div>
            <div style="font-size:.72rem;color:var(--muted);">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Growing' }}</div>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="uw-nav-item" style="width:100%;border:none;background:none;cursor:pointer;color:var(--muted);">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="width:1.1rem;height:1.1rem;"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Sign out
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="uw-nav-item" style="color:var(--muted);">
          Sign in to continue
        </a>
      @endauth
    </div>
  </aside>

  {{-- ── Main content ── --}}
  <main class="uw-main">
    @hasSection('header')
      <header class="uw-page-header">
        @yield('header')
      </header>
    @endif

    @if (session('success'))
      <div class="uw-notice uw-notice-primary" style="margin-bottom:1.5rem;border-radius:var(--radius-sm);">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="var(--primary)" style="width:1.2rem;height:1.2rem;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span style="color:var(--fg);font-size:.9rem;">{{ session('success') }}</span>
      </div>
    @endif

    @if (session('error'))
      <div class="uw-notice uw-notice-danger" style="margin-bottom:1.5rem;border-radius:var(--radius-sm);">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="var(--danger)" style="width:1.2rem;height:1.2rem;flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        <span style="color:var(--fg);font-size:.9rem;">{{ session('error') }}</span>
      </div>
    @endif

    @if (session('info'))
      <div class="uw-notice uw-notice-accent" style="margin-bottom:1.5rem;border-radius:var(--radius-sm);">
        <span style="color:var(--fg);font-size:.9rem;">{{ session('info') }}</span>
      </div>
    @endif

    @yield('content')
  </main>

</div>

@stack('scripts')
</body>
</html>
