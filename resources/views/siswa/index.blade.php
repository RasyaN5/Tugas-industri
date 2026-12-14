<!DOCTYPE html>
<html lang="id">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
@include('siswa.navbar.nav')

<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Daftar Siswa</h1>
        <div class="d-flex flex-wrap gap-2">
            <form action="{{ route('siswa.index') }}" class="d-flex" role="search">
                <input class="form-control me-2" type="search" name="search" value="{{ request('search') }}" placeholder="Cari siswa" aria-label="Cari siswa"/>
                <button class="btn btn-outline-primary" type="submit">Cari</button>
            </form>
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
        </div>
    </div>
    <hr>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
            @foreach ($siswa as $item)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title h6 mb-0">{{ $item->nama_lengkap }}</h5>
                                @if ($item->jenis_kelamin == 'L')
                                    <span class="badge text-bg-success">{{ $item->jenis_kelamin }}</span>
                                @else
                                    <span class="badge text-bg-warning">{{ $item->jenis_kelamin }}</span>
                                @endif
                            </div>
                            <p class="card-text small text-muted mb-0">
                                {{ $item->nomor_induk }}<br>
                                {{ $item->tempat_lahir }}, {{ $item->tanggal_lahir }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent d-flex gap-2">
                            <a href="{{ route('siswa.show', $item->id) }}" class="btn btn-sm btn-success">Detail</a>
                            <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('siswa.destroy', $item->id) }}" method="post" class="ms-auto m-0">@csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @if(empty($siswa))
        <div class="alert alert-secondary mb-0">Belum ada data siswa.</div>
    @endif
</main>
</body>
</html>
