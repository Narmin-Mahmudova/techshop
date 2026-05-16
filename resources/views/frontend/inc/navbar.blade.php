<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="/" class="text-xl font-bold tracking-tighter text-blue-600">TECH <span class="text-slate-400">SHOP</span></a>
        
        <div class="flex items-center space-x-8 text-sm font-medium">
            <a href="{{ route('shop.index') }}" class="text-slate-600 hover:text-blue-600 transition-colors">Kataloq</a>
            
            @auth
                <a href="{{ route('orders.index') }}" class="hover:text-blue-600 transition-colors">Sifarişlərim</a>
                
                <a href="{{ route('favorites.index') }}" class="hover:text-blue-600 transition-colors flex items-center gap-1 group">
                    Sevimlilər
                    @if(Auth::user()->favoriteProducts->count() > 0)
                        <span class="bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center">
                            {{ Auth::user()->favoriteProducts->count() }}
                        </span>
                    @endif
                </a>
                
                <div class="flex items-center space-x-4 border-l pl-8 border-slate-200">
                    <span class="text-slate-500 italic">{{ Auth::user()->name }}</span>
                    
                    @if(Auth::user()->is_admin)
                        <a href="{{ route('admin.index') }}" class="text-red-500 hover:text-red-700 transition-colors">Admin</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors">Çıxış</button>
                    </form>
                </div>
            @else
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="hover:text-blue-600 transition-colors">Giriş</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-full hover:bg-blue-700 transition-shadow">Qeydiyyat</a>
                </div>
            @endauth

            <a href="{{ route('cart.index') }}" class="relative group">
                <span class="bg-slate-100 px-4 py-2 rounded-full group-hover:bg-blue-50 transition-colors">
                    Səbət ({{ count(session('cart', [])) }})
                </span>
            </a>
        </div>
    </div>
</nav>