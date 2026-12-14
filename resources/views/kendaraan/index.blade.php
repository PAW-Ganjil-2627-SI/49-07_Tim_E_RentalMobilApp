
@extends('layouts.app')

@section('content')

<style>
    .edit-section {
        display: none;
        background: #fffdf5;
        border: 2px dashed #f0ad4e;
    }
</style>

<div class="container">

    <!-- Informasi Pengguna -->
    <div style="background: #ffffff; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; overflow: hidden;">
        <div style="float: left; line-height: 35px; font-size: 15px; color: #1e293b;">
            Halo, <b>{{ auth()->user()->name }}</b>
        </div>
    </div>

    <!-- Header -->
    <header>
        <h1>Pengelolaan Data Mobil Rental</h1>
        <p>Periksa detail kendaraan, tambahkan data baru, dan perbarui informasi armada.</p>
    </header>

    @if(request('view') == 'detail')

        <!-- Halaman Detail Kendaraan -->
        <nav>
            <a href="{{ route('kendaraan.index') }}">
                &larr; Kembali ke Data Kendaraan
            </a>
        </nav>

        <div class="section">
            <h2>Detail Unit Kendaraan</h2>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Plat</th>
                        <th>Merk Kendaraan</th>
                        <th>Tahun Pembuatan</th>
                        <th>Tipe Transmisi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kendaraan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nomor_plat }}</td>
                            <td>{{ $item->merk }}</td>
                            <td>{{ $item->tahun_pembuatan }}</td>
                            <td>{{ $item->tipe_transmisi }}</td>
                            <td>
                                <span style="color: var(--green); font-weight: 600;">
                                    Tersedia
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada data kendaraan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    @else

        <!-- Tombol Detail -->
        <nav>
            <a href="{{ route('kendaraan.index', ['view' => 'detail']) }}">
                Lihat Detail Data Kendaraan &rarr;
            </a>
        </nav>

        <!-- Notifikasi Berhasil -->
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Notifikasi Error -->
        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Tambah Kendaraan -->
        <div class="section" id="form-tambah-section">
            <h2>Input Data Kendaraan</h2>

            <form action="{{ route('kendaraan.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nomor_plat">Nomor Plat:</label>
                    <input
                        type="text"
                        id="nomor_plat"
                        name="nomor_plat"
                        value="{{ old('nomor_plat') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="merk">Merk Kendaraan:</label>
                    <input
                        type="text"
                        id="merk"
                        name="merk"
                        value="{{ old('merk') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="tahun_pembuatan">Tahun Pembuatan:</label>
                    <input
                        type="number"
                        id="tahun_pembuatan"
                        name="tahun_pembuatan"
                        value="{{ old('tahun_pembuatan') }}"
                        min="1900"
                        max="2099"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="tipe_transmisi">Tipe Transmisi:</label>
                    <select id="tipe_transmisi" name="tipe_transmisi" required>
                        <option value="">-- Pilih Transmisi --</option>

                        <option value="Manual" {{ old('tipe_transmisi') == 'Manual' ? 'selected' : '' }}>
                            Manual
                        </option>

                        <option value="Otomatis" {{ old('tipe_transmisi') == 'Otomatis' ? 'selected' : '' }}>
                            Otomatis
                        </option>
                    </select>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-primary">
                        Simpan Data
                    </button>

                    <button type="reset">
                        Batal / Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- Form Edit Kendaraan -->
        <div class="section edit-section" id="form-edit-section">
            <h2>Edit Data Kendaraan</h2>

            <form id="form-edit" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="edit_nomor_plat">Nomor Plat:</label>
                    <input
                        type="text"
                        id="edit_nomor_plat"
                        name="nomor_plat"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="edit_merk">Merk Kendaraan:</label>
                    <input
                        type="text"
                        id="edit_merk"
                        name="merk"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="edit_tahun_pembuatan">Tahun Pembuatan:</label>
                    <input
                        type="number"
                        id="edit_tahun_pembuatan"
                        name="tahun_pembuatan"
                        min="1900"
                        max="2099"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="edit_tipe_transmisi">Tipe Transmisi:</label>
                    <select id="edit_tipe_transmisi" name="tipe_transmisi" required>
                        <option value="Manual">Manual</option>
                        <option value="Otomatis">Otomatis</option>
                    </select>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-primary">
                        Simpan Perubahan
                    </button>

                    <button
                        type="button"
                        onclick="batalEdit()"
                        style="background: #e2e8f0;"
                    >
                        Batal Edit
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar Kendaraan -->
        <div class="section" id="daftar-kendaraan">
            <h2>Daftar Unit Kendaraan</h2>

            <table>
                <thead>
                    <tr>
                        <th>Nomor Plat</th>
                        <th>Merk</th>
                        <th>Tahun Pembuatan</th>
                        <th>Tipe Transmisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kendaraan as $item)
                        <tr>
                            <td>{{ $item->nomor_plat }}</td>
                            <td>{{ $item->merk }}</td>
                            <td>{{ $item->tahun_pembuatan }}</td>
                            <td>{{ $item->tipe_transmisi }}</td>

                            <td>
                                <div class="action-buttons">

                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="bukaFormEdit(
                                            '{{ $item->id }}',
                                            '{{ $item->nomor_plat }}',
                                            '{{ $item->merk }}',
                                            '{{ $item->tahun_pembuatan }}',
                                            '{{ $item->tipe_transmisi }}'
                                        )"
                                    >
                                        Edit
                                    </button>

                                    @if(auth()->user()->role == 'admin')
                                        <form
                                            action="{{ route('kendaraan.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                Belum ada data kendaraan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    @endif

</div>

<!-- JavaScript untuk Edit Kendaraan -->
<script>
    function bukaFormEdit(id, plat, merk, tahun, transmisi) {

        document.getElementById('form-tambah-section').style.display = 'none';
        document.getElementById('form-edit-section').style.display = 'block';

        document.getElementById('form-edit').action = "/kendaraan/" + id;

        document.getElementById('edit_nomor_plat').value = plat;
        document.getElementById('edit_merk').value = merk;
        document.getElementById('edit_tahun_pembuatan').value = tahun;
        document.getElementById('edit_tipe_transmisi').value = transmisi;

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    function batalEdit() {

        document.getElementById('form-edit-section').style.display = 'none';
        document.getElementById('form-tambah-section').style.display = 'block';

    }
</script>

@endsection