<header class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
    <!-- 1. Top Bar Pengumuman Prodi -->
    <div class="bg-blue-900 text-white text-xs py-2 px-4 text-center font-medium tracking-wide">
         Official Store Program Studi Sistem Informasi - Universitas Mercu Buana Yogyakarta (UMBY)
    </div>

    <!-- 2. Navbar Utama -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
            
            <!-- Logo & Identitas Prodi SI UMBY -->
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="https://pmb.mercubuana-yogya.ac.id/assets/images/umby.png" 
                     alt="Logo UMBY" 
                     class="h-11 w-auto object-contain">
                <div>
                    <span class="text-lg font-black tracking-tight text-blue-900 block leading-tight">
                        Ecommerce <span class="text-blue-600">SI UMBY</span>
                    </span>
                    <span class="text-[10px] text-slate-500 font-semibold uppercase tracking-wider block">
                        Fakultas Teknologi Informasi
                    </span>
                </div>
            </a>

            <!-- Search Bar Produk & Modul Kuliah -->
            <div class="hidden md:flex flex-1 max-w-md mx-6">
                <div class="relative w-full">
                    <input type="text" 
                           placeholder="Cari merchandise, modul kuliah, buku ajar..." 
                           class="w-full pl-10 pr-4 py-2 text-sm bg-slate-100 border border-transparent rounded-full focus:bg-white
                            focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-2.85z"/>
                    </svg>
                </div>
            </div>

            <!-- Keranjang Belanja & Akun Mahasiswa -->
            <div class="flex items-center gap-4">
                <!-- Cart Icon + Counter Badge -->
                <a href="#" class="relative p-2 text-slate-600 hover:text-blue-700 transition" title="Keranjang Belanja">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="absolute top-1 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[11px] font-bold 
                    leading-none text-white bg-blue-700 rounded-full">
                        2
                    </span>
                </a>

            <!-- Autentikasi Breeze -->
            @auth
                <!-- Kondisi: Pengguna Sudah Login (Bisa Mahasiswa atau Admin) -->
                <div class="flex items-center gap-3">
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" 
                    class="text-sm font-semibold text-blue-900 hover:text-blue-700 transition flex items-center gap-1">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Halo, {{ strtok(Auth::user()->name, " ") }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs text-rose-600 font-semibold hover:underline bg-rose-50 px-2 py-1 rounded">
                            Keluar
                        </button>
                    </form>
                </div>
            @else
                <!-- Kondisi: Pengunjung Belum Login -->
                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-700 transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="hidden sm:inline-block px-4 py-2 text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg shadow-sm transition">
                    Daftar Akun
                </a>
            @endauth
        </div>

        <!-- 3. Navigasi Utama Header: Kategori, Produk, & Tentang (Tanpa Sub-menu) -->
        <nav class="hidden sm:flex items-center justify-between py-3 border-t border-slate-100 text-sm font-medium text-slate-600">
            <div class="flex items-center gap-7">
                <!-- Menu Beranda -->
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'text-blue-900 font-bold' : 'text-slate-700 font-semibold hover:text-blue-900' }} transition py-1">
                    Beranda
                </a>

                <!-- Menu Kategori (Langsung ke Halaman Kategori) -->
                <a href="{{ url('/kategori') }}" class="{{ request()->is('kategori*') ? 'text-blue-900 font-bold' : 'text-slate-700 font-semibold hover:text-blue-900' }} transition py-1">
                    Kategori
                </a>

                <!-- Menu Produk (Langsung ke Halaman Katalog Produk) -->
                <a href="{{ url('/produk') }}" class="{{ request()->is('produk*') ? 'text-blue-900 font-bold' : 'text-slate-700 font-semibold hover:text-blue-900' }} transition py-1">
                    Produk
                </a>

                <!-- Menu Tentang -->
                <a href="{{ url('/tentang') }}" class="{{ request()->is('tentang*') ? 'text-blue-900 font-bold' : 'text-slate-700 font-semibold hover:text-blue-900' }} transition py-1">
                    Tentang
                </a>
            </div>
        </nav>

        <!-- 4. Bar Navigasi Khusus Layar Ponsel (Mobile Quick Bar) -->
        <div class="flex sm:hidden items-center gap-2 py-2.5 overflow-x-auto border-t border-slate-100 text-xs font-semibold whitespace-nowrap">
            <a href="{{ url('/') }}" class="px-3 py-1 {{ request()->is('/') ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} rounded-full">Beranda</a>
            <a href="{{ url('/kategori') }}" class="px-3 py-1 {{ request()->is('kategori*') ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} rounded-full">Kategori</a>
            <a href="{{ url('/produk') }}" class="px-3 py-1 {{ request()->is('produk*') ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} rounded-full">Produk</a>
            <a href="{{ url('/tentang') }}" class="px-3 py-1 {{ request()->is('tentang*') ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} rounded-full">Tentang</a>
        </div>
    </div>
</header>