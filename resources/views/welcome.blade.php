<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Data Siswa</a>
        </div>
    </nav>

    <main class="container py-5 text-center">
        <h1 class="display-5 fw-bold">Data siswa, tertata rapi.</h1>
        <p class="lead text-muted mb-4">Tambah, cari, dan perbarui data siswa dari satu daftar.</p>
        <a href="{{ route('siswa.index') }}" class="btn btn-primary btn-lg">Buka daftar siswa</a>
    </main>
</body>
</html>
