<!-- Navbar Header AdminLTE -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Tombol Toggle Sidebar & Menu Kiri -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a>
    </li>
    <!-- Pintasan untuk cek tampilan toko mahasiswa langsung -->
    <li class="nav-item d-none d-sm-inline-block">
      <a href="{{ url('/') }}" target="_blank" class="nav-link text-primary font-weight-bold">
        <i class="fas fa-external-link-alt mr-1"></i> Lihat Toko
      </a>
    </li>
  </ul>

  <!-- Menu Kanan: Profil Admin -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown">
      <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-user-circle mr-1"></i>
        <span class="font-weight-semibold">Admin SI UMBY</span>
      </a>
      <div class="dropdown-menu dropdown-menu-right">
        <span class="dropdown-header">Pengelola Toko</span>
        <div class="dropdown-divider"></div>
        <a href="#" class="dropdown-item">
          <i class="fas fa-user-cog mr-2 text-muted"></i> Pengaturan Akun
        </a>
        <div class="dropdown-divider"></div>
        <a href="{{ url('/') }}" class="dropdown-item text-danger">
          <i class="fas fa-sign-out-alt mr-2"></i> Keluar ke Beranda
        </a>
      </div>
    </li>
  </ul>
</nav>