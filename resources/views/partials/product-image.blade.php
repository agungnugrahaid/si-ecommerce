@php
    $imgUrl = App\Services\ProductCatalog::imageUrl($item['gambar'] ?? null);
@endphp

@if ($imgUrl)
    <img src="{{ $imgUrl }}"
         alt="{{ $item['nama'] }}"
         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
@else
    <div class="{{ $boxSize ?? 'w-16 h-16 rounded-xl' }} bg-white text-slate-700 flex items-center 
    justify-center shadow-xs border border-slate-200/50 group-hover:scale-105 transition-transform duration-200">
        <svg class="{{ $iconSize ?? 'w-8 h-8' }} text-slate-600" fill="none" stroke="currentColor" 
        viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" 
            d="{{ $item['icon_path'] }}"/>
        </svg>
    </div>
@endif