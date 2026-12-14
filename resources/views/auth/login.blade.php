<!DOCTYPE html>
<html lang="id">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('siswa.partials.style')
</head>
<body class="sk">
    @include('siswa.navbar.nav')
<main class="container" style="min-height:90vh;display:flex;flex-direction:column;justify-content:center;align-items:center;padding:2rem 0">
    <a class="sk-brand sk-brand-dark mb-4" href="{{ url('/') }}">
        <span class="sk-brand-mark">S</span>
        <span>Data Siswa</span>
    </a>

    <div class="sk-panel" style="width:100%;max-width:420px">
        <div class="sk-panel-head">
            <div>
                <h1 class="sk-title sk-title-sm">Login</h1>
            </div>
        </div>

        <form action="{{ route('login') }}" method="post">@csrf
            <div style="display:grid;gap:1rem;padding:1.5rem">
                <div class="sk-field">
                    <label class="sk-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="sk-input" placeholder="nama@email.com" autocomplete="email" required autofocus>
                    @error('email')
                        <div class="small" style="color:var(--sk-danger)">{{ $message }}</div>
                    @enderror
                </div>
                <div class="sk-field">
                    <label class="sk-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="sk-input" placeholder="Masukkan password" autocomplete="current-password" required>
                    @error('password')
                        <div class="small" style="color:var(--sk-danger)">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="sk-panel-foot">
                <button type="submit" class="sk-btn sk-btn-mark" style="width:100%">Masuk</button>
            </div>
        </form>
    </div>
</main>
</body>
</html>
