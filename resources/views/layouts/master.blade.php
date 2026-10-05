<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul dinamis: Jika halaman anak tidak mengisi, gunakan default -->
    <title>@yield('title', 'Belajar Layouting')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .header { background: #4f46e5; color: white; padding: 15px; 
        border-radius: 8px; }
        .content { margin: 20px 0; padding: 20px; 
        border: 1px solid #ddd; border-radius: 8px; }
        .footer { background: #f3f4f6; padding: 10px; 
        text-align: center; border-radius: 8px; }
    </style>
</head>
<body>

    <!-- Memanggil potongan navbar -->
    @include('partials.navbar-latihan')

    <!-- Tempat masuk konten dinamis dari file anak -->
    <div class="content">
        @yield('konten_utama')
    </div>

    <div class="footer">
        <p>&copy; E-Commerce</p>
    </div>

</body>
</html>