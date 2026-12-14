
<!DOCTYPE html>
<html lang="en">
<head>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('siswa.partials.style')
</head>
<body class="sk">
<div class="container sk-hero">
    <header class="sk-hero-top rounded-pill" style="background-color: #e9dfb2">
        <a class="sk-brand sk-brand-dark ms-4" href="{{ route('home') }}">
            <span class="sk-brand-mark">S</span>
            <span>Data Siswa</span>
        </a>
    </header>

    <main class="sk-hero-body">
        <div>
            <h1>Data siswa, tertata rapi.</h1>
            <p class="sk-hero-lead">Tambah, cari, dan perbarui data siswa dari satu daftar.</p>
            <a href="{{ route('siswa.index') }}" class="sk-btn sk-btn-mark">Buka daftar siswa</a>
        </div>

        <div class="sk-idcard" aria-hidden="true">
            <div class="sk-idcard-band">Kartu siswa</div>
            <div class="sk-idcard-body">
                <div class="sk-avatar sk-avatar-lg">C</div>
                <div>
                    <div class="sk-idcard-name">Contoh Siswa</div>
                    <div class="sk-card-id">2026001</div>
                </div>
            </div>
            <div class="sk-idcard-meta">Tempat lahir, 2009-04-12</div>
        </div>
    </main>
</div>
</body>
</html>
