<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <!-- Memanggil Navbar Terpisah -->
    @include('partials.navbar')

    <!-- Konten Utama -->
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-2xl shadow-lg">
        <h1 class="text-xl font-bold mb-4">Selamat Datang</h1>
        <p class="text-gray-600">Konten utama website Anda berada di sini dengan gaya yang seragam.</p>
    </div>

</body>
</html>