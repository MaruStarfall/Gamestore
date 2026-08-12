<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'GameStore')</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
      <!-- Logo -->
      <a class="navbar-brand d-flex align-items-center">
        <img src="https://via.placeholder.com/40" alt="Logo" class="me-2 rounded-circle" style="height: 40px;">
        <span class="fw-bold">GameStore</span>
      </a>

      <!-- Toggle -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu -->
      <div class="collapse navbar-collapse justify-content-end" id="navbarMenu">
        <ul class="navbar-nav mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link {{ request()->is('customer/dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('customer/katalog') ? 'active' : '' }}" href="{{ route('customer.katalog') }}">Katalog</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('customer.request') }}">Request Game</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('customer.katalogrequest') }}">Katalog Request Game</a></li>

          @auth
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ Auth::user()->name }}</a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('customer.requestdata') }}">Hasil Request</a></li>
                <li><a class="dropdown-item" href="{{ route('customer.chat.index') }}">Chat</a></li>
                <li><a class="dropdown-item" href="{{ route('customer.purchase.history') }}">Riwayat</a></li>
                <li>
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item">Logout</button>
                  </form>
                </li> 
              </ul>
            </li>
          @else
            <li class="nav-item"><a href="{{ route('login') }}" class="btn btn-outline-light ms-2">Login</a></li>
            <li class="nav-item"><a href="{{ route('register') }}" class="btn btn-primary ms-2">Register</a></li>
          @endauth
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-4">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
