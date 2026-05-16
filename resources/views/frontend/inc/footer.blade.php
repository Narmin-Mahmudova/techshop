<footer class="bg-slate-900 text-slate-400 mt-20 border-t border-slate-800">
    <div class="max-w-6xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            
            <div class="space-y-4">
                <a href="/" class="text-xl font-bold text-white tracking-wider">
                    Tech<span class="text-blue-500">Shop</span>
                </a>
                <p class="text-sm leading-relaxed text-slate-400">
                    Tələbələr və texnologiya həvəskarları üçün ən son rəqəmsal cihazlar və aksesuarların tək ünvanı.
                </p>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Keçidlər</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('shop.index') }}" class="hover:text-white transition">Kataloq</a></li>
                    <li><a href="{{ route('orders.index') }}" class="hover:text-white transition">Sifarişlərim</a></li>
                    <li><a href="#" class="hover:text-white transition">Sevimlilər</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Dəstək</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Tez-Tez Verilən Suallar</a></li>
                    <li><a href="#" class="hover:text-white transition">Çatdırılma və Geri Qaytarma</a></li>
                    <li><a href="#" class="hover:text-white transition">İstifadə Şərtləri</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4 text-sm uppercase tracking-wider">Əlaqə</h4>
                <ul class="space-y-2 text-sm">
                    <li><span class="text-slate-300">Ünvan:</span> Bakı şəhəri, Azadlıq pr. 34</li>
                    <li><span class="text-slate-300">E-poçt:</span> support@unishop.az</li>
                    <li><span class="text-slate-300">Telefon:</span> +994 (12) 123 45 67</li>
                </ul>
            </div>

        </div>

        <div class="border-t border-slate-800 mt-12 pt-6 text-center text-xs text-slate-500 flex flex-col md:flex-row justify-between items-center gap-4">
            <p>&copy; {{ date('Y') }} UniShop. Bütün hüquqlar qorunur.</p>
            <div class="flex gap-4">
                <a href="#" class="hover:text-slate-300">Instagram</a>
                <a href="#" class="hover:text-slate-300">LinkedIn</a>
                <a href="#" class="hover:text-slate-300">GitHub</a>
            </div>
        </div>
    </div>
</footer>