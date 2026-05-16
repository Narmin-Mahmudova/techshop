@extends('frontend.layout.app')

@section('content')

{{-- Səbət elementləri üçün axıcı dumanlı animasiya --}}
<style>
    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(-15px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .animate-fade-in-right {
        animation: fadeInRight 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }
</style>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold tracking-tight text-slate-900 mb-8">Səbətiniz</h1>

    {{-- AJAX Bildirişləri --}}
    <div id="ajax-alert" class="hidden bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-6 flex items-center shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span id="ajax-alert-message" class="font-medium">Səbət yeniləndi!</span>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-6 flex items-center shadow-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-6 py-4 rounded-2xl mb-6 flex items-center shadow-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    @if(count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            {{-- SOL TƏRƏF: MƏHSUL SİYAHISI --}}
            <div class="lg:col-span-2 flex flex-col gap-5">
                @foreach($cart as $id => $details)
                    <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100/80 flex flex-col sm:flex-row items-center justify-between gap-6 relative group transition-all duration-300 hover:shadow-[0_15px_35px_rgba(0,0,0,0.04)] animate-fade-in-right" 
                         style="animation-delay: {{ $loop->index * 0.05 }}s;"
                         data-id="{{ $id }}">
                        
                        {{-- MƏHSULU SİLMƏK ÜÇÜN "X" DÜYMƏSİ --}}
                        {{-- Düzgün variant --}}
                        <form action="{{ route('cart.remove', $id) }}" method="POST" class="absolute top-4 right-4 z-10">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all duration-200" title="Məhsulu sil">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </form>

                        {{-- Şəkil Bölməsi --}}
                        <div class="flex items-center gap-6 w-full sm:w-auto">
                            <div class="w-24 h-24 bg-slate-50 border border-slate-100 rounded-2xl overflow-hidden flex-shrink-0 p-2 flex items-center justify-center">
                                @php 
                                    $imgUrl = isset($details['image']) ? $details['image'] : '';
                                    $src = str_starts_with($imgUrl, 'http') ? $imgUrl : asset('storage/products/' . $imgUrl);
                                @endphp
                                <img src="{{ $imgUrl ? $src : 'https://via.placeholder.com/150' }}" class="w-full h-full object-contain transform group-hover:scale-105 transition-transform duration-300" alt="{{ $details['name'] }}">
                            </div>
                            
                            {{-- Məhsul Məlumatları --}}
                            <div>
                                <h3 class="font-bold text-lg text-slate-900 group-hover:text-blue-600 transition-colors">{{ $details['name'] }}</h3>
                                <p class="text-blue-600 font-extrabold mt-1">{{ number_format($details['price'], 2) }} ₼</p>
                            </div>
                        </div>
                        
                        {{-- DİNAMİK MIQDAR SEÇİCİ (+ / -) VƏ QİYMƏT --}}
                        <div class="flex items-center justify-between sm:justify-end gap-8 w-full sm:w-auto border-t sm:border-t-0 pt-4 sm:pt-0 border-slate-100/70">
                            <div class="text-sm text-slate-400 flex items-center gap-2">
                                <span>Miqdar:</span>
                                <div class="flex items-center border border-slate-200/80 rounded-xl overflow-hidden bg-slate-50/50 p-0.5">
                                    <button type="button" onclick="changeQuantity('{{ $id }}', -1)" class="px-2.5 py-1 text-slate-500 hover:bg-slate-200/70 rounded-lg transition font-extrabold">-</button>
                                    <span id="qty-{{ $id }}" class="px-3 py-1 bg-white text-slate-900 font-bold text-sm min-w-[35px] text-center rounded-md shadow-sm border border-slate-100">{{ $details['quantity'] }}</span>
                                    <button type="button" onclick="changeQuantity('{{ $id }}', 1)" class="px-2.5 py-1 text-slate-500 hover:bg-slate-200/70 rounded-lg transition font-extrabold">+</button>
                                </div>
                            </div>

                            <div id="total-{{ $id }}" class="text-xl font-black text-slate-900 tracking-tight min-w-[100px] text-right">
                                {{ number_format($details['price'] * $details['quantity'], 2) }} ₼
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- SAĞ TƏRƏF: SİFARİŞ ÖZƏTİ VƏ KUPON BÖLMƏSİ --}}
            <div class="flex flex-col gap-6 sticky top-8">
                
                {{-- Kupon Bloku --}}
                <div class="bg-white rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] border border-slate-100">
                    <h2 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M6 20a1 1 0 02-1-1v-4.586a1 1 0 01.293-.707l7-7a1 1 0 011.414 0l4.586 4.586a1 1 0 010 1.414l-7 7a1 1 0 01-.707.293H6z" />
                        </svg>
                        Endirim Kuponu
                    </h2>
                    <form action="{{ route('coupon.apply') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="coupon_code" placeholder="Kupon kodunu daxil edin" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-slate-700 placeholder-slate-400 transition-all text-sm">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 active:scale-95 text-white px-5 py-3 rounded-2xl font-semibold text-sm transition-all shadow-sm">Yoxla</button>
                    </form>
                    
                    @if(session('coupon'))
                        <div class="mt-3 flex items-center justify-between bg-blue-50 border border-blue-100 text-blue-700 px-4 py-2.5 rounded-xl text-xs font-semibold animate-fade-in-right" style="animation-delay: 0.1s">
                            <span>Aktiv Kupon: <strong class="bg-blue-600 text-white px-2 py-0.5 rounded ml-1">{{ session('coupon.code') }}</strong></span>
                            <form action="{{ route('coupon.remove') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-blue-600 hover:text-red-500 font-bold transition-colors ml-2">Sil</button>
                            </form>
                        </div>
                    @endif
                </div>

                {{-- Yekun Hesab Bloku --}}
                <div class="bg-white rounded-3xl p-8 shadow-[0_12px_40px_rgba(0,0,0,0.03)] border border-slate-100 flex flex-col justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 mb-6">Sifarişin Cəmi</h2>
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between items-center text-slate-500 pb-3 border-b border-slate-100/70">
                                <span>Məhsul sayı:</span>
                                <span class="font-semibold text-slate-800">{{ count($cart) }} növ</span>
                            </div>
                            
                            @if(session('coupon'))
                                <div class="flex justify-between items-center text-emerald-600 font-semibold pb-3 border-b border-slate-100/70">
                                    <span>Kupon Endirimi:</span>
                                    <span>-{{ number_format(session('coupon.discount'), 2) }} ₼</span>
                                </div>
                            @endif

                            <div class="pt-4 flex justify-between items-end">
                                <span class="text-slate-600 font-medium">Ümumi məbləğ:</span>
                                <span id="final-total" class="text-3xl font-black text-slate-900 tracking-tight">
                                    {{ number_format(session('coupon') ? ($total - session('coupon.discount')) : $total, 2) }} ₼
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <form action="{{ route('checkout') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full bg-slate-950 hover:bg-slate-900 active:scale-[0.98] text-white text-center py-4 rounded-2xl font-bold text-lg transition-all shadow-md hover:shadow-xl">
                            Sifarişi Tamamla
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @else
        {{-- Boş Səbət --}}
        <div class="max-w-md mx-auto text-center py-20 bg-white rounded-[40px] shadow-[0_12px_40px_rgba(0,0,0,0.02)] border border-slate-100 px-6 animate-fade-in-right">
            <div class="w-24 h-24 bg-slate-50 text-slate-400 border border-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 mb-2">Səbətiniz boşdur</h2>
            <p class="text-slate-400 mb-8 text-sm">Görünür hələ seçim etməmisiniz. Kataloqumuza baxmağa nə dərsiniz?</p>
            <a href="{{ route('shop.index') }}" class="inline-block bg-blue-600 text-white px-10 py-4 rounded-2xl font-bold hover:bg-blue-700 active:scale-95 shadow-lg shadow-blue-600/10 transition-all">Alış-verişə başla</a>
        </div>
    @endif
</div>

{{-- AJAX JAVASCRIPT KODLARI (Tamamilə toxunulmaz qaldı) --}}
<script>
function changeQuantity(id, amount) {
    const qtyElement = document.getElementById(`qty-${id}`);
    let currentQty = parseInt(qtyElement.innerText);
    let newQty = currentQty + amount;

    if (newQty < 1) return;

    qtyElement.innerText = newQty;

    fetch("{{ route('cart.update') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            id: id,
            quantity: newQty
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById(`total-${id}`).innerText = data.itemTotal + " ₼";
            document.getElementById('final-total').innerText = data.finalTotal + " ₼";

            const alertBox = document.getElementById('ajax-alert');
            alertBox.classList.remove('hidden');
            setTimeout(() => alertBox.classList.add('hidden'), 2000);
        } else {
            qtyElement.innerText = currentQty;
        }
    })
    .catch(error => {
        console.error("Xəta baş verdi:", error);
        qtyElement.innerText = currentQty;
    });
}
</script>
@endsection