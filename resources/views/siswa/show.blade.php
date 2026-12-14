<!DOCTYPE html>
<html lang="id">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('siswa.partials.style')
</head>
<body class="sk">
@include('siswa.navbar.nav')

<main class="container sk-main">
    <div class="sk-narrow">
        <div class="sk-panel">
            <div class="sk-panel-head">
                <div>
                    <h1 class="sk-title sk-title-sm">{{ $show->nama_lengkap }}</h1>
                    <p class="sk-sub">Detail siswa</p>
                </div>
            </div>

            <dl class="sk-dl">
                <div class="sk-dl-row"><dt>Nomor induk</dt><dd>{{ $show->nomor_induk }}</dd></div>
                <div class="sk-dl-row"><dt>Email</dt><dd>{{ $show->email }}</dd></div>
                <div class="sk-dl-row">
                    <dt>Jenis kelamin</dt>
                    <dd>{{ strtoupper($show->jenis_kelamin) == 'P' ? 'Perempuan' : 'Laki-laki' }}</dd>
                </div>
                <div class="sk-dl-row"><dt>Nomor telepon</dt><dd>{{ $show->nomor_telepon }}</dd></div>
                <div class="sk-dl-row"><dt>Tempat lahir</dt><dd>{{ $show->tempat_lahir }}</dd></div>
                <div class="sk-dl-row"><dt>Tanggal lahir</dt><dd>{{ $show->tanggal_lahir }}</dd></div>
                <div class="sk-dl-row"><dt>Alamat</dt><dd>{{ $show->alamat }}</dd></div>
            </dl>

            <div class="sk-panel-foot">
                <a href="{{ route('siswa.index') }}" class="sk-btn sk-btn-ghost">Kembali</a>
                <a href="{{ route('siswa.edit', $show->id) }}" class="sk-btn sk-btn-mark">Edit</a>
            </div>
        </div>
    </div>
</main>
</body>
</html>
