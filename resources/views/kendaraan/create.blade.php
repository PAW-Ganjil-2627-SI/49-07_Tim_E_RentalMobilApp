<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Kendaraan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">

    <header>
        <h1>Pengelolaan Data Mobil Rental</h1>
        <p>Periksa detail kendaraan, tambahkan data baru, dan perbarui informasi agar selalu sesuai dengan kondisi terkini.</p>
    </header>

    <nav>
        <a href="{{ route('kendaraan.index') }}">&larr; Kembali ke Data Kendaraan</a>
    </nav>

    <div class="section">
        <h2>Input Data Kendaraan</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kendaraan.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nomor_plat">Nomor Plat:</label>
                <input type="text" id="nomor_plat" name="nomor_plat" value="{{ old('nomor_plat') }}" required>
            </div>

            <div class="form-group">
                <label for="merk">Merk Kendaraan:</label>
                <input type="text" id="merk" name="merk" value="{{ old('merk') }}" required>
            </div>

            <div class="form-group">
                <label for="tahun_pembuatan">Tahun Pembuatan:</label>
                <input type="number" id="tahun_pembuatan" name="tahun_pembuatan" value="{{ old('tahun_pembuatan') }}" min="1900" max="2099" required>
            </div>

            <div class="form-group">
                <label for="tipe_transmisi">Tipe Transmisi:</label>
                <select id="tipe_transmisi" name="tipe_transmisi" required>
                    <option value="">-- Pilih Transmisi --</option>
                    <option value="Manual" {{ old('tipe_transmisi') == 'Manual' ? 'selected' : '' }}>Manual</option>
                    <option value="Otomatis" {{ old('tipe_transmisi') == 'Otomatis' ? 'selected' : '' }}>Otomatis</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-primary">Simpan Data</button>
                <button type="reset">Batal / Reset</button>
            </div>
        </form>
    </div>

</div>
</body>
</html>