<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail {{ $show->nama_lengkap }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
@include('siswa.navbar.nav')

<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h1 class="h4 mb-0">Detail dari: {{ $show->nama_lengkap }}</h1>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><b>Nama:</b> {{ $show->nama_lengkap }}</li>
                    <li class="list-group-item"><b>Nomor Induk:</b> {{ $show->nomor_induk }}</li>
                    <li class="list-group-item"><b>Email:</b> {{ $show->email }}</li>
                    <li class="list-group-item"><b>Jenis Kelamin:</b> {{ strtoupper($show->jenis_kelamin) == 'P' ? 'Perempuan' : 'Laki-Laki' }}</li>
                    <li class="list-group-item"><b>Nomor Telepon:</b> {{ $show->nomor_telepon }}</li>
                    <li class="list-group-item"><b>Tempat Lahir:</b> {{ $show->tempat_lahir }}</li>
                    <li class="list-group-item"><b>Tanggal Lahir:</b> {{ $show->tanggal_lahir }}</li>
                    <li class="list-group-item"><b>Alamat:</b> {{ $show->alamat }}</li>
                </ul>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
                    <a href="{{ route('siswa.edit', $show->id) }}" class="btn btn-warning">Edit</a>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
