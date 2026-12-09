<!-- Kategori Produk - Store SI UMBY -->
<section id="kategori" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 sm:mt-14">
    <div class="flex items-end justify-between mb-6">
        <div>
            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Kategori Produk</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih perlengkapan kuliah dan atribut resmi 
                berdasarkan kategori</p>
        </div>
        <a href="{{ url('/kategori') }}" class="text-xs sm:text-sm font-semibold text-blue-800 hover:text-blue-900 
        transition flex items-center gap-1">
            <span>Lihat Semua</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        @foreach ($categories ?? [] as $kat)
            <a href="{{ url('/kategori?filter=' . $kat['slug']) }}" 
               class="group bg-white p-5 rounded-xl border border-slate-200/90 hover:border-blue-700/60 
               hover:shadow-md 
               transition-all duration-200 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 rounded-lg bg-slate-100 group-hover:bg-blue-900 group-hover:text-white 
                    text-slate-700 flex items-center justify-center transition-colors duration-200 mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" 
                            d="{{ $kat['icon_path'] }}"/>
                        </svg>
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm group-hover:text-blue-900 transition-colors">
                        {{ $kat['nama'] }}
                    </h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                        {{ $kat['deskripsi'] }}
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs 
                font-medium text-slate-600">
                    <span>{{ $kat['count'] ?? 0 }} Produk</span>
                    <span class="text-blue-800 group-hover:translate-x-0.5 transition-transform">→</span>
                </div>
            </a>
        @endforeach
    </div>
</section>