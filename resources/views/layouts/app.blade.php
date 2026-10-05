<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul dinamis dengan default Ecommerce Prodi SI UMBY -->
    <title>@yield('title', 'Ecommerce Prodi SI UMBY - Official Store')</title>

    <!-- Tailwind CSS & JS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen antialiased">

    <!-- 1. Header / Navbar Toko SI UMBY -->
    @include('partials.header')

    <!-- 2. Konten Dinamis Halaman -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- 3. Footer Kampus UMBY -->
    @include('partials.footer')

    @stack('scripts')
</body>
</html>