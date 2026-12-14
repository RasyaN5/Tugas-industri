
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
                <div class="sk-avatar sk-avatar-lg" aria-hidden="true">{{ mb_strtoupper(mb_substr($updt->nama_lengkap, 0, 1)) }}</div>
                <div>
                    <h1 class="sk-title sk-title-sm">Edit data siswa</h1>
                    <p class="sk-sub">{{ $updt->nama_lengkap }}</p>
                </div>
            </div>
            <form action="{{ route('siswa.update', $updt->id) }}" method="post">@csrf @method('put')
                <div class="sk-form-grid">
                    <div class="sk-field sk-field-wide">
                        <label class="sk-label" for="nama_lengkap">Nama lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $updt->nama_lengkap) }}" class="sk-input" placeholder="Masukkan nama">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="nomor_induk">Nomor induk</label>
                        <input type="text" id="nomor_induk" name="nomor_induk" value="{{ old('nomor_induk', $updt->nomor_induk) }}" class="sk-input" placeholder="Masukkan nomor induk">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $updt->email) }}" class="sk-input" placeholder="Masukkan email">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="nomor_telepon">Nomor telepon</label>
                        <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $updt->nomor_telepon) }}" class="sk-input" placeholder="Masukkan nomor telepon">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="jenis_kelamin">Jenis kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="sk-input">
                            <option @readonly(true)>Jenis Kelamin</option>
                            <option value="L" @selected(strtoupper(old('jenis_kelamin', $updt->jenis_kelamin)) == 'L')>Laki-Laki</option>
                            <option value="P" @selected(strtoupper(old('jenis_kelamin', $updt->jenis_kelamin)) == 'P')>Perempuan</option>
                        </select>
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="tempat_lahir">Tempat lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $updt->tempat_lahir) }}" class="sk-input" placeholder="Masukkan tempat lahir">
                    </div>
                    <div class="sk-field">
                        <label class="sk-label" for="tanggal_lahir">Tanggal lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $updt->tanggal_lahir) }}" class="sk-input">
                    </div>
                    <div class="sk-field sk-field-wide">
                        <label class="sk-label" for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $updt->alamat) }}" class="sk-input" placeholder="Masukkan alamat">
                    </div>
                </div>
                <div class="sk-panel-foot">
                    <a href="{{ route('siswa.index') }}" class="sk-btn sk-btn-ghost">Kembali</a>
                    <button type="submit" class="sk-btn sk-btn-mark">Simpan perubahan</button>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
