<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Praktikum Susulan') - Mantis</title>
  <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
  <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">
</head>
<body>
  <nav class="pc-sidebar">
    <div class="navbar-wrapper">
      <div class="navbar-content">
        <ul class="pc-navbar">
          <li class="pc-item pc-caption">
            <label>Praktikum Susulan</label>
          </li>
          <li class="pc-item">
            <a href="{{ route('praksul.index') }}" class="pc-link">
              <span class="pc-micon"><i class="ti ti-home"></i></span>
              <span class="pc-mtext">Dashboard</span>
            </a>
          </li>
          {{-- Tambahkan <li class="pc-item"> baru di sini untuk tiap pertemuan yang kamu susulkan --}}
        </ul>
      </div>
    </div>
  </nav>

  <div class="pc-container">
    <div class="pc-content">
      @yield('content')
    </div>
  </div>

  <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/fonts/custom-font.js') }}"></script>
  <script src="{{ asset('assets/js/pcoded.js') }}"></script>
</body>
</html>
