<!DOCTYPE html>
<html >
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('siswa.partials.style')
</head>
<body class="sk">
@include('siswa.navbar.nav')

<main class="container sk-main">
    <div class="sk-head">
        <div>
            <h1 class="sk-title">Daftar siswa</h1>
        </div>
        <div class="sk-tools">
            <form action="{{ route('siswa.index') }}" class="sk-search" role="search">
                <input class="sk-input" type="search" name="search" value="{{ request('search') }}" placeholder="Cari siswa" aria-label="Cari siswa"/>
                <button class="sk-btn sk-btn-primary" type="submit">Cari</button>
            </form>
            <a href="{{ route('siswa.create') }}" class="sk-btn sk-btn-mark">Tambah siswa</a>
        </div>
    </div>

        <div class="sk-grid">
            @foreach ($siswa as $item)
                <article class="sk-card">
                    <div class="sk-card-body">
                        <div class="sk-card-text">
                            <h2 class="sk-card-name">{{ $item->nama_lengkap }}</h2>
                            <div class="sk-card-id">{{ $item->nomor_induk }}</div>
                        </div>
                        @if ($item->jenis_kelamin == 'L')
                            <span class="sk-badge sk-badge-l" title="Laki-laki">{{ $item->jenis_kelamin }}</span>
                        @else
                            <span class="sk-badge sk-badge-p" title="Perempuan">{{ $item->jenis_kelamin }}</span>
                        @endif
                    </div>
                    <div class="sk-card-meta">{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir }}</div>
                    <div class="sk-card-actions">
                        <a href="{{ route('siswa.show', $item->id) }}" class="sk-act">Detail</a>
                        <a href="{{ route('siswa.edit', $item->id) }}" class="sk-act">Edit</a>
                        <form action="{{ route('siswa.destroy', $item->id) }}" method="post" class="sk-push m-0">@csrf
                            @method('delete')
                            <button type="submit" class="sk-act sk-act-danger">Hapus</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
</main>
</body>
</html>
