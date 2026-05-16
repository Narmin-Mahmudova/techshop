@extends('frontend.layout.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">
    <header class="mb-10">
        <h1 class="text-4xl font-bold tracking-tight text-slate-900">Sevimli Məhsullarım</h1>
        <p class="text-slate-500 mt-2 text-lg">Bəyəndiyiniz bütün məhsullar burada toplanır.</p>
    </header>

    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
                <div class="bg-white rounded-3xl p-4 shadow-sm border border-slate-100 hover:shadow-xl transition-all relative group">
                    <div class="aspect-square bg-slate-50 rounded-2xl mb-4 overflow-hidden text-center">
                        @if($product->image)
                            <img src="{{ asset('storage/products/' . $product->image) }}" class="w-full h-full object-contain p-2">
                        @else
                            <span class="text-slate-300 flex items-center justify-center h-full">Şəkil yoxdur</span>
                        @endif
                    </div>

                    <h3 class="font-semibold text-lg text-slate-900">{{ $product->name }}</h3>
                    
                    <div class="mt-6 flex justify-between items-center">
                        <span class="text-xl font-bold text-slate-900">{{ number_format($product->price, 2) }} ₼</span>
                        
                        <div class="flex space-x-2">
                            {{-- Sevimlidən çıxar --}}
                            <form action="{{ route('favorites.toggle', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="p-2 text-red-500 bg-red-50 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
            <p class="text-slate-500 text-lg font-medium">Siyahınız boşdur.</p>
            <a href="{{ route('shop.index') }}" class="mt-4 inline-block text-blue-600 hover:underline">Kataloqa qayıt</a>
        </div>
    @endif
</div>
@endsection