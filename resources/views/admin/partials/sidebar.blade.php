<!-- Main Sidebar Container AdminLTE -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo Kampus UMBY -->
  <a href="{{ route('admin.dashboard') }}" class="brand-link">
    <img src="https://pmb.mercubuana-yogya.ac.id/assets/images/umby.png" 
         alt="Logo UMBY" 
         class="brand-image img-circle elevation-3" 
         style="opacity: .9; background-color: #ffffff; padding: 2px;">
    <span class="brand-text font-weight-bold">Admin SI UMBY</span>
  </a>

  <!-- Sidebar Menu List -->
  <div class="sidebar">
    <nav class="mt-3">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        
        <!-- Menu Utama: Dashboard -->
        <li class="nav-item">
          <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') 
          ? 'active' : '' }}">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- Header: Manajemen Katalog Produk -->
        <li class="nav-header">MANAJEMEN KATALOG</li>

        <li class="nav-item">
          <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            <i class="nav-icon fas fa-tags"></i>
            <p>Kategori Produk</p>
          </a>
        </li>

        <!-- <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-box-open"></i>
            <p>Daftar Produk & Modul</p>
          </a>
        </li> -->

        <li class="nav-item">
       <a href="{{ route('admin.produk.index') }}" class="nav-link 
       {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
         <i class="nav-icon fas fa-box-open"></i>
         <p>Daftar Produk & Modul</p>
       </a>
     </li>

        <!-- Header: Transaksi & Loket Kampus -->
        <li class="nav-header">TRANSAKSI & PESANAN</li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-shopping-bag"></i>
            <p>
              Pesanan Masuk
              <span class="badge badge-info right">3</span>
            </p>
          </a>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-map-marker-alt"></i>
            <p>Pickup Loket Kampus</p>
          </a>
        </li>

        <!-- Header: Navigasi Cepat -->
        <li class="nav-header">ETALASE PENGUNJUNG</li>

        <li class="nav-item">
          <a href="{{ url('/') }}" target="_blank" class="nav-link">
            <i class="nav-icon fas fa-store"></i>
            <p>Buka Toko Frontend</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>