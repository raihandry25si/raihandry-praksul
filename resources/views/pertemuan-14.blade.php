<!DOCTYPE html>
<html lang="en">

<head>
  <title>Pertemuan 14 - Lighthouse Audit | Mantis</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap">
  <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
  <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">
</head>

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>

  <!-- [ Sidebar Menu ] start -->
  <nav class="pc-sidebar">
    <div class="navbar-wrapper">
      <div class="m-header">
        <a href="{{ url('/') }}" class="b-brand text-primary">
          <img src="{{ asset('assets/images/logo-dark.svg') }}" class="img-fluid logo-lg" alt="logo">
        </a>
      </div>
      <div class="navbar-content">
        <ul class="pc-navbar">
          <li class="pc-item">
            <a href="{{ url('/') }}" class="pc-link">
              <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
              <span class="pc-mtext">Dashboard</span>
            </a>
          </li>
          <li class="pc-item active">
            <a href="{{ url('/pertemuan/14') }}" class="pc-link">
              <span class="pc-micon"><i class="ti ti-gauge"></i></span>
              <span class="pc-mtext">Pertemuan 14</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- [ Sidebar Menu ] end -->

  <!-- [ Header Topbar ] start -->
  <header class="pc-header">
    <div class="header-wrapper">
      <div class="me-auto pc-mob-drp">
        <ul class="list-unstyled">
          <li class="pc-h-item pc-sidebar-collapse">
            <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
          <li class="pc-h-item pc-sidebar-popup">
            <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <!-- [ Header Topbar ] end -->

  <!-- [ Main Content ] start -->
  <div class="pc-container">
    <div class="pc-content">
      <div class="page-header">
        <div class="page-block">
          <div class="row align-items-center">
            <div class="col-md-12">
              <div class="page-header-title">
                <h5 class="m-b-10">Pertemuan 14</h5>
              </div>
              <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
                <li class="breadcrumb-item" aria-current="page">Pertemuan 14</li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h5>Hasil Pengujian Lighthouse - https://byoncombat.com/en</h5>
            </div>
            <div class="card-body">
              <div class="row g-4 mb-4">
                <div class="col-12 text-center">
                  <img src="{{ asset('assets/images/Screenshot/lighthouse-byon-1.png') }}" alt="Lighthouse BYON Halaman 1" class="img-fluid rounded border">
                </div>
                <div class="col-12 text-center">
                  <img src="{{ asset('assets/images/Screenshot/lighthouse-byon-2.png') }}" alt="Lighthouse BYON Halaman 2" class="img-fluid rounded border">
                </div>
                <div class="col-12 text-center">
                  <img src="{{ asset('assets/images/Screenshot/lighthouse-byon-3.png') }}" alt="Lighthouse BYON Halaman 3" class="img-fluid rounded border">
                </div>
                <div class="col-12 text-center">
                  <img src="{{ asset('assets/images/Screenshot/lighthouse-byon-4.png') }}" alt="Lighthouse BYON Halaman 4" class="img-fluid rounded border">
                </div>
                <div class="col-12 text-center">
                  <img src="{{ asset('assets/images/Screenshot/lighthouse-byon-5.png') }}" alt="Lighthouse BYON Halaman 5" class="img-fluid rounded border">
                </div>
                <div class="col-12 text-center">
                  <img src="{{ asset('assets/images/Screenshot/lighthouse-byon-6.png') }}" alt="Lighthouse BYON Halaman 6" class="img-fluid rounded border">
                </div>
              </div>

              <hr class="my-4">

              <p class="mb-2"><strong>Berikut 5 perbaikan dari website BYON :</strong></p>
              <ul class="mb-0">
                <li>Kecilkan &amp; rapikan gambar utama — gambar yang muncul paling besar di awal halaman sekarang bikin loading terasa lama banget (sampai 11,7 detik), jadi kecilkan ukuran file-nya dan jangan pasang lazy load di gambar paling atas.</li>
                <li>Kurangi skrip yang bikin berat — ada banyak kode JavaScript yang jalan terlalu lama dan sebagian sebenarnya nggak kepakai saat halaman baru dibuka, jadi hapus yang nggak perlu dan pecah pemuatannya biar halaman nggak gampang macet.</li>
                <li>Jangan tahan tampilan saat memuat file — ada beberapa file CSS/skrip yang menghalangi halaman tampil lebih cepat, jadi tunda pemuatan yang belum dibutuhkan di awal dan buang CSS yang nggak dipakai.</li>
                <li>Manfaatkan memori browser (cache) — atur penyimpanan cache supaya pengunjung yang balik lagi atau klik tombol back/forward nggak perlu mengulang proses muat dari nol.</li>
                <li>Rapikan teks, kontras, dan keamanan dasar — perbaiki warna teks yang kurang kontras sama latar, rapikan urutan judul (h1–h6) dan atribut ARIA, lalu pasang aturan keamanan dasar di server supaya situs lebih aman.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- [ Main Content ] end -->

  <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/fonts/custom-font.js') }}"></script>
  <script src="{{ asset('assets/js/pcoded.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
  <script>layout_change('light');</script>
  <script>change_box_container('false');</script>
  <script>layout_rtl_change('false');</script>
  <script>preset_change("preset-1");</script>
  <script>font_change("Public-Sans");</script>
</body>

</html>
