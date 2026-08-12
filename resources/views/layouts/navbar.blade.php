<!-- resources/views/layouts/navbar.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin Dashboard')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f5f6fa;
    }
    .sidebar {
      min-height: 100vh;
      background-color: #0d6efd;
      color: white;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
    }
    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 5px;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">

    <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 d-md-block sidebar py-4">
      <div class="px-3">
        <h4 class="text-white mb-4"> Controll Bar </h4>
        <ul class="nav flex-column">
          <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('admin.games.index') }}">🎮 Katalog Game</a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('admin.chat.index') }}">💬 Chat</a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('admin.storagerequest') }}">📩 Request Customer</a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('admin.uploadrequest') }}">🛅 Accepted Request</a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('admin.games.indexrequest') }}">📇 Katalog Request</a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('admin.games.create') }}">📤 Upload Game</a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('admin.laporan') }}">📚 Laporan </a>
          </li>
          <li class="nav-item mb-2">
            <a class="nav-link text-white" href="{{ route('admin.review') }}">📝 review </a>
          </li>
          <li class="nav-item mt-3">
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button class="btn btn-light btn-sm w-100" type="submit">🚪 Logout</button>
            </form>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
      @yield('content')
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
