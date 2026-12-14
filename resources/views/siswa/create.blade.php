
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
                <h1 class="sk-title sk-title-sm">Tambah siswa</h1>
            </div>
            <form action="{{ route('siswa.store') }}" method="post">@csrf
                <div class="sk-form-grid">
                    <div class="sk-field sk-field-wide">
                        <label class="sk-label" for="nama_lengkap">Nama lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="sk-input" placeholder="Masukkan nama">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="nomor_induk">Nomor induk</label>
                        <input type="text" id="nomor_induk" name="nomor_induk" value="{{ old('nomor_induk') }}" class="sk-input" placeholder="Masukkan nomor induk">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="sk-input" placeholder="Masukkan email">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="password">password</label>
                        <input type="password" id="password" name="password" value="{{ old('password') }}" class="sk-input" placeholder="Masukkan password">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="nomor_telepon">Nomor telepon</label>
                        <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" class="sk-input" placeholder="Masukkan nomor telepon">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="jenis_kelamin">Jenis kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="sk-input">
                            <option @readonly(true)>Jenis Kelamin</option>
                            <option value="L" @selected(old('jenis_kelamin') == 'L')>Laki-Laki</option>
                            <option value="P" @selected(strtoupper(old('jenis_kelamin', '')) == 'P')>Perempuan</option>
                        </select>
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="tempat_lahir">Tempat lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="sk-input" placeholder="Masukkan tempat lahir">
                    </div>
                    <div class="sk-field sk-field-wide">
                        <label class="sk-label" for="tanggal_lahir">Tanggal lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="sk-input">
                    </div>
                    <div class="sk-field sk-field-wide">
                        <label class="sk-label" for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" class="sk-input" placeholder="Masukkan alamat">
                    </div>
                </div>
                <div class="sk-panel-foot">
                    <a href="{{ route('siswa.index') }}" class="sk-btn sk-btn-ghost">Kembali</a>
                    <button type="submit" class="sk-btn sk-btn-mark">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
