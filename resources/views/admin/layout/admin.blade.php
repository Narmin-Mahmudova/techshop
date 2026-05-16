<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 flex flex-row-reverse">

    <!-- Sağ Sidebar -->
    <aside class="w-72 h-screen sticky top-0 bg-white border-l border-slate-200 p-6 flex flex-col justify-between">
        <div>
            <div class="mb-10 px-2">
                <h2 class="text-xl font-bold tracking-tighter text-blue-600">ADNSU <span class="text-slate-400">ADMIN</span></h2>
            </div>
            
            <nav class="space-y-2">
                <a href="/admin/dashboard" class="flex items-center space-x-3 space-x-reverse px-4 py-3 rounded-2xl bg-blue-50 text-blue-600 font-semibold">
                    <span>Panel</span>
                </a>
                <a href="/admin/orders" class="flex items-center space-x-3 space-x-reverse px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 transition-all">
                    <span>Sifarişlər</span>
                </a>
                <a href="/admin/products" class="flex items-center space-x-3 space-x-reverse px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 transition-all">
                    <span>Məhsullar</span>
                </a>
            </nav>
        </div>

        <div class="border-t border-slate-100 pt-6">
            <a href="/" class="text-sm text-slate-400 hover:text-blue-600 flex items-center space-x-2 space-x-reverse px-4">
                <span>Sayta qayıt</span>
            </a>
        </div>
    </aside>

    <!-- Əsas Məzmun -->
    <main class="flex-1 min-h-screen p-10">
        @yield('content')
    </main>

</body>
</html>