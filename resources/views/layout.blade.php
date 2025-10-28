<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'My Laravel Website')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #f8f9fa, #e3f2fd);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .gradient-bg {
      background: linear-gradient(90deg,
        rgba(2, 0, 36, 1) 0%,
        rgba(3, 45, 61, 1) 0%,
        rgba(6, 73, 95, 1) 20%,
        rgba(9, 84, 121, 1) 35%,
        rgba(8, 82, 134, 1) 41%,
        rgba(7, 89, 152, 1) 50%,
        rgba(5, 98, 180, 1) 64%,
        rgba(3, 150, 214, 1) 78%,
        rgba(1, 181, 235, 1) 87%,
        rgba(0, 149, 255, 1) 100%
      );
    }

    .navbar-nav {
      margin: 0 auto;
    }

    nav a.nav-link {
      color: white !important;
      font-weight: 500;
      font-size: 1.05rem;
      margin: 0 25px;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
      border-bottom: 3px solid transparent;
      padding-bottom: 5px;
    }

    nav a.nav-link:hover {
      text-decoration: none;
      color: #ffd700 !important;
      transform: scale(1.1);
    }

    /* Active link style */
    nav a.nav-link.active {
      border-bottom: 3px solid #ffd700;
      color: #ffd700 !important;
      font-weight: 600;
      transform: scale(1.1);
    }

    .card:hover {
      transform: scale(1.03);
      transition: all 0.3s ease;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg gradient-bg shadow-sm fixed-top">
  <div class="container justify-content-center">
    <div class="collapse navbar-collapse show" id="navbarMenu">
      <ul class="navbar-nav text-center">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
            <i class="bi bi-house-door-fill"></i> Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
            <i class="bi bi-person-badge-fill"></i> About
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">
            <i class="bi bi-images"></i> Gallery
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5 pt-5">
  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
