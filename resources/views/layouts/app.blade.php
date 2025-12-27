<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'pendaftaran') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/dashboard">
        {{ config('app.name', 'App') }}
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

      {{-- MENU KIRI --}}
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      @if(session()->has('user'))

          <li class="nav-item">
              <a class="nav-link" href="/dashboard">Dashboard</a>
          </li>

          {{-- ADMIN --}}
          @if(session('user')['role'] === 'admin')
              <li class="nav-item">
                  <a class="nav-link" href="/kegiatan">Manajemen Kegiatan</a>
              </li>
              <li class="nav-item">
                  <a class="nav-link" href="/user">User</a>
              </li>
              <li class="nav-item">
                  <a class="nav-link" href="/laporan">Laporan</a>
              </li>
          @endif

          {{-- USER --}}
          @if(session('user')['role'] === 'user')
              <li class="nav-item">
                  <a class="nav-link" href="/daftar-kegiatan">Daftar Kegiatan</a>
              </li>
          @endif

      @endif
      </ul>

      {{-- MENU KANAN --}}
      <ul class="navbar-nav">
      @if(session()->has('user'))
          <li class="nav-item">
              <span class="nav-link text-warning">
                  Hi, {{ session('user')['name'] }}
                  <small class="text-muted">({{ session('user')['role'] }})</small>
              </span>
          </li>
          <li class="nav-item">
              <a class="nav-link" href="/logout">Logout</a>
          </li>
      @else
          <li class="nav-item">
              <a class="nav-link" href="/login">Login</a>
          </li>
      @endif
      </ul>

    </div>
  </div>
</nav>

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
