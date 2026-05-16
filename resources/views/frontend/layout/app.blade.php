<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>TECH Shop</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#fcfcfc] text-slate-900">

    @include('frontend.inc.navbar')

    <main class="max-w-7xl mx-auto px-6 py-12">
        @yield('content')
    </main>

    @include('frontend.inc.footer')

</body>
</html>