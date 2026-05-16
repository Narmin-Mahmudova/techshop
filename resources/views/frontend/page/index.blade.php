@extends('frontend.layout.app')

@section('content')

{{-- Vizual premium effektlər üçün CSS animasiyaları --}}
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes modalScaleIn {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-card-fade {
        animation: fadeInUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }
    .animate-modal-pop {
        animation: modalScaleIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>

{{-- YENİ ƏLAVƏ OLUNAN BANNER ŞƏKLİ --}}
<div class="w-full mb-10 overflow-hidden rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100">
    <img src="{{ asset('storage/products/hero-banner.png') }}" alt="Yeni Nəsil Texnologiyalar" class="w-full h-auto object-cover max-h-[500px]">
</div>

{{-- HEADER + AXTARİŞ YAN-YANA --}}
<div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-10">
    
    {{-- Sol tərəf: Başlıq --}}
    <header>
        <h1 class="text-4xl font-bold tracking-tight text-slate-900">Məhsul Kataloqu</h1>
        <p class="text-slate-500 mt-2 text-lg">Yeni gələn ən son texnoloji məhsullar.</p>
    </header>
    
    {{-- Sağ tərəf: Axtarış forması --}}
    <div class="w-full lg:w-auto lg:min-w-[420px]">
        <form action="{{ route('shop.index') }}" method="GET" class="flex gap-2">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Məhsul axtar..." 
                    class="w-full pl-12 pr-4 py-3 rounded-2xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 placeholder-slate-400 transition-all shadow-sm"
                >
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-2xl font-semibold transition-all shadow-sm hover:shadow-md active:scale-95 whitespace-nowrap">
                Axtar
            </button>
        </form>
    </div>
</div>

{{-- Kodun qalan hissəsi (Məhsul şəbəkəsi və Modal) olduğu kimi davam edir... --}}

{{-- Məhsul şəbəkəsi --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    @forelse($products as $key => $product)
        {{-- Karta klik edəndə openQuickView funksiyası işə düşür --}}
        <div class="bg-white rounded-3xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 hover:shadow-[0_20px_40px_rgba(59,130,246,0.06)] hover:-translate-y-1.5 transition-all duration-300 relative group flex flex-col justify-between h-full cursor-pointer animate-card-fade"
             style="animation-delay: {{ $key * 0.04 }}s;"
             onclick="openQuickView(event, '{{ $product->name }}', '{{ asset('storage/products/' . $product->image) }}', '{{ $product->description }}', '{{ number_format($product->price, 2) }}', '{{ route('cart.add', $product->id) }}')">
            
            <div>
                {{-- FAVORİT DÜYMƏSİ (stopPropagation ilə üst-üstə düşmənin qarşısı alınır) --}}
                @auth
                    <form action="{{ route('favorites.toggle', $product->id) }}" method="POST" class="absolute top-5 right-5 z-10" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" class="p-2.5 rounded-full bg-white/90 backdrop-blur-sm shadow-md hover:shadow-lg transition-all duration-200 hover:scale-110 border border-slate-100/80">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $product->isFavoritedBy(auth()->user()) ? 'text-red-500 fill-red-500' : 'text-slate-400 hover:text-red-500' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="{{ $product->isFavoritedBy(auth()->user()) ? 'currentColor' : 'none' }}">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="absolute top-5 right-5 z-10 p-2.5 rounded-full bg-white/90 backdrop-blur-sm shadow-md text-slate-400 hover:text-red-500 transition-all border border-slate-100/80" onclick="event.stopPropagation();">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </a>
                @endauth

                {{-- ŞƏKİL + NİŞAN --}}
                <div class="aspect-square bg-slate-50/70 rounded-2xl mb-4 overflow-hidden relative flex items-center justify-center p-4">
                    
                    {{-- ƏN ÇOX SATAN NİŞANI --}}
                    @if($product->name == 'iPhone 15' || $product->name == 'Monitor' || $product->name == 'Dinamik' || $product->name == 'Çanta' || $product->name == 'Router' || $product->name == 'USB Hub' || $product->name == 'Web Kamera' || $product->name == 'Xarici Disk' || $product->name == 'Ağıllı Saat' || $product->name == 'Smart Saat')
                        <div class="absolute top-3 left-3 z-20">
                            <div class="bg-gradient-to-br from-amber-500 to-orange-500 text-white text-[9px] font-black uppercase leading-tight w-11 h-11 rounded-full shadow-md border-2 border-white flex items-center justify-center text-center px-1 tracking-tighter">
                                Ən çox<br>satan
                            </div>
                        </div>
                    @endif

                    {{-- ŞƏKLİN ÜZƏRİNDƏKİ DAİRƏVİ ENDİRİM NİŞANLARI --}}
                    @if($product->name == 'iPhone 15')
                        <div class="absolute top-3 left-14 z-20">
                            <div class="bg-red-600 text-white text-[10px] font-black w-10 h-10 rounded-full shadow-md border-2 border-white flex items-center justify-center">
                                -10%
                            </div>
                        </div>
                    @elseif($product->name == 'Monitor')
                        <div class="absolute top-3 left-14 z-20">
                            <div class="bg-red-600 text-white text-[10px] font-black w-10 h-10 rounded-full shadow-md border-2 border-white flex items-center justify-center">
                                -31%
                            </div>
                        </div>
                    @elseif($product->name == 'USB Hub')
                        <div class="absolute top-3 left-14 z-20">
                            <div class="bg-red-600 text-white text-[10px] font-black w-10 h-10 rounded-full shadow-md border-2 border-white flex items-center justify-center">
                                -20%
                            </div>
                        </div>
                    @elseif($product->name == 'Web Kamera')
                        <div class="absolute top-3 left-14 z-20">
                            <div class="bg-red-600 text-white text-[10px] font-black w-10 h-10 rounded-full shadow-md border-2 border-white flex items-center justify-center">
                                -15%
                            </div>
                        </div>
                    @elseif($product->name == 'Xarici Disk')
                        <div class="absolute top-3 left-14 z-20">
                            <div class="bg-red-600 text-white text-[10px] font-black w-10 h-10 rounded-full shadow-md border-2 border-white flex items-center justify-center">
                                -25%
                            </div>
                        </div>
                    @elseif($product->name == 'Ağıllı Saat' || $product->name == 'Smart Saat')
                        <div class="absolute top-3 left-14 z-20">
                            <div class="bg-red-600 text-white text-[10px] font-black w-10 h-10 rounded-full shadow-md border-2 border-white flex items-center justify-center">
                                -12%
                            </div>
                        </div>
                    @endif

                    @if($product->image)
                        <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            {{-- MƏHSUL MƏLUMATI --}}
            <div>
                <h3 class="font-bold text-lg text-slate-900 group-hover:text-blue-600 transition-colors duration-200">{{ $product->name }}</h3>
                <p class="text-sm text-slate-400 mt-1 min-h-[40px]">{{ \Illuminate\Support\Str::limit($product->description, 40) }}</p>

                {{-- KÖHNƏ QİYMƏTLƏR VƏ FAİZ LENTLƏRİ --}}
                <div class="mt-3 h-5 flex items-center gap-2">
                    @if($product->name == 'iPhone 15')
                        <span class="text-sm text-slate-400 line-through">1,888.80 ₼</span>
                        <span class="bg-red-50 text-red-600 text-[10px] font-bold px-1.5 py-0.5 rounded-md">-10%</span>
                    @elseif($product->name == 'Monitor')
                        <span class="text-sm text-slate-400 line-through">347.80 ₼</span>
                        <span class="bg-red-50 text-red-600 text-[10px] font-bold px-1.5 py-0.5 rounded-md">-31%</span>
                    @elseif($product->name == 'USB Hub')
                        <span class="text-sm text-slate-400 line-through">31.25 ₼</span>
                        <span class="bg-red-50 text-red-600 text-[10px] font-bold px-1.5 py-0.5 rounded-md">-20%</span>
                    @elseif($product->name == 'Web Kamera')
                        <span class="text-sm text-slate-400 line-through">115.00 ₼</span>
                        <span class="bg-red-50 text-red-600 text-[10px] font-bold px-1.5 py-0.5 rounded-md">-15%</span>
                    @elseif($product->name == 'Xarici Disk')
                        <span class="text-sm text-slate-400 line-through">160.00 ₼</span>
                        <span class="bg-red-50 text-red-600 text-[10px] font-bold px-1.5 py-0.5 rounded-md">-25%</span>
                    @elseif($product->name == 'Ağıllı Saat' || $product->name == 'Smart Saat')
                        <span class="text-sm text-slate-400 line-through">135.00 ₼</span>
                        <span class="bg-red-50 text-red-600 text-[10px] font-bold px-1.5 py-0.5 rounded-md">-12%</span>
                    @endif
                </div>

                {{-- NƏĞD QİYMƏT VƏ SƏBƏTƏ AT DÜYMƏSİ --}}
                <div class="mt-3 flex justify-between items-center pt-2 border-t border-slate-50">
                    <span class="text-2xl font-black text-slate-900 tracking-tight">{{ number_format($product->price, 2) }} ₼</span>
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-2xl transition-all shadow-md active:scale-90">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-slate-500 text-lg">Axtarışınıza uyğun məhsul tapılmadı.</p>
            <a href="{{ route('shop.index') }}" class="text-blue-600 font-medium mt-2 inline-block hover:underline">Bütün məhsullara qayıt</a>
        </div>
    @endforelse
</div>


{{-- ========================================================================= --}}
{{-- PREMIUM TEZ BAXIŞ MODALI (QUICK VIEW MODAL) --}}
{{-- ========================================================================= --}}
<div id="quickViewModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all duration-300" onclick="closeQuickViewModal()">
    
    {{-- Modal Kartı --}}
    <div class="bg-white rounded-[32px] max-w-3xl w-full p-6 md:p-8 shadow-2xl border border-slate-100 flex flex-col md:flex-row gap-8 relative animate-modal-pop max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
        
        {{-- BAĞLAMA "X" DÜYMƏSİ --}}
        <button onclick="closeQuickViewModal()" class="absolute top-5 right-5 p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-all duration-200 z-30">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Sol blok: Böyük Şəkil Teatri --}}
        <div class="w-full md:w-1/2 aspect-square bg-slate-50 border border-slate-100/70 rounded-2xl p-6 flex items-center justify-center flex-shrink-0">
            <img id="modalProductImage" src="" class="w-full h-full object-contain" alt="">
        </div>

        {{-- Sağ blok: Detallar --}}
        <div class="w-full md:w-1/2 flex flex-col justify-between pt-2">
            <div>
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest bg-blue-50/70 px-3 py-1 rounded-full">Məhsul Haqqında</span>
                <h2 id="modalProductName" class="text-3xl font-black text-slate-900 mt-3 tracking-tight"></h2>
                
                <div class="h-px bg-slate-100 my-4"></div>
                
                <p id="modalProductDescription" class="text-slate-500 leading-relaxed text-sm overflow-y-auto max-h-[160px] pr-2"></p>
            </div>

            <div class="mt-6 md:mt-0">
                <div class="bg-slate-50/80 p-4 rounded-2xl border border-slate-100/80 flex items-center justify-between mb-4">
                    <span class="text-slate-400 font-medium text-sm">Nağd alış qiyməti:</span>
                    <span id="modalProductPrice" class="text-3xl font-black text-blue-600 tracking-tight"></span>
                </div>

                {{-- Səbətə at form düyməsi --}}
                <form id="modalCartForm" action="" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white py-4 rounded-2xl font-bold transition-all shadow-lg shadow-blue-600/10 flex items-center justify-center gap-2 text-base">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Səbətə Əlavə Et
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

{{-- JAVASCRIPT REZERVASIYA MƏNTİQLƏRİ --}}
<script>
    function openQuickView(event, name, imageSrc, description, price, cartAction) {
        // Kliklənən element favorit ürək butonu, səbət plus butonu və ya forma daxildirsə modalı açma
        if (event.target.closest('button') || event.target.closest('a') || event.target.closest('form')) {
            return;
        }

        // Modala dataları ötürək
        document.getElementById('modalProductName').innerText = name;
        document.getElementById('modalProductImage').src = imageSrc;
        document.getElementById('modalProductImage').alt = name;
        document.getElementById('modalProductDescription').innerText = description || 'Bu məhsul üçün əlavə texniki təsvir daxil edilməyib.';
        document.getElementById('modalProductPrice').innerText = price + " ₼";
        document.getElementById('modalCartForm').action = cartAction;

        // Modalı göstərək
        const modal = document.getElementById('quickViewModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Səhifənin scroll olmasını donduraq
        document.body.style.overflow = 'hidden';
    }

    function closeQuickViewModal() {
        const modal = document.getElementById('quickViewModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        
        // Səhifənin scroll-unu geri qaytaraq
        document.body.style.overflow = 'auto';
    }

    // Esc basanda bağlansın
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeQuickViewModal();
        }
    });
</script>

@endsection