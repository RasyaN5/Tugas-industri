<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('siswa.partials.style')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sk-bar">
    <div class="container">
        <a class="sk-brand" href="{{ route('siswa.index') }}">
            <span class="sk-brand-mark">S</span>
            <span>Data Siswa</span>
        </a>
        <button class="navbar-toggler sk-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav ms-auto">
                <a href="{{  route('home')  }}" class="sk-navlink">Home</a>
                <a href="{{ route('siswa.index') }}" class="sk-navlink {{ request()->routeIs('siswa.*') ? 'is-active' : '' }}">Siswa</a>
                <form action="{{  route('logout')  }}" method="post">
                    <button type="submit" class="bg-transparent " style="color:#c3cad0; border: none;">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
    <h1 class="text-center">Selamat Datang {{  $siswa->nama_lengkap  }}</h1>
</body>
</html>
