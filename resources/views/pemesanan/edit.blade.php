@extends('layouts.app')

@section('judul', 'Edit Pemesanan')

@section('content')
    <!-- Informasi Pengguna -->
    <div style="background: #ffffff; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; overflow: hidden;">
        <div style="float: left; line-height: 35px; font-size: 15px; color: #1e293b;">
            Halo, <b>{{ auth()->user()->name }}</b>
        </div>
    </div>

    <!-- Header -->
    <header>
        <h1>Edit Data Pemesanan</h1>
        <p>Perbarui data pelanggan, paket rental, dan waktu sewa.</p>
    </header>

    <!-- Tombol Kembali -->
    <nav>
        <a href="{{ route('pemesanan.index') }}">
            &larr; Kembali ke Data Pemesanan
        </a>
    </nav>

    <!-- ===== FORM EDIT PEMESANAN (UPDATE) ===== -->
    <div class="section">
        <h2>Form Edit Pemesanan</h2>

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('pemesanan.update', $pemesanan->id_pemesanan) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_pelanggan">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan" maxlength="100"
                    placeholder="Masukkan nama pelanggan"
                    value="{{ old('nama_pelanggan', $pemesanan->nama_pelanggan) }}" required>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="tel" name="no_hp" id="no_hp" maxlength="20"
                    placeholder="Contoh: 081234567890"
                    value="{{ old('no_hp', $pemesanan->no_hp) }}" required>
            </div>

            <div class="form-group">
                <label for="paket_rental">Paket Rental</label>
                <select name="paket_rental" id="paket_rental" required>
                    <option value="">Pilih Paket Rental</option>
                    @foreach ($hargaPaket as $paket => $harga)
                        <option value="{{ $paket }}"
                            {{ old('paket_rental', $pemesanan->paket_rental) === $paket ? 'selected' : '' }}>
                            {{ $paket }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_sewa">Tanggal Mulai Sewa</label>
                <input type="date" name="tanggal_sewa" id="tanggal_sewa"
                    value="{{ old('tanggal_sewa', $pemesanan->tanggal_sewa) }}" required>
            </div>

            <div class="form-group">
                <label for="jam_mulai">Jam Mulai Sewa</label>
                <input type="time" name="jam_mulai" id="jam_mulai"
                    value="{{ old('jam_mulai', substr($pemesanan->jam_mulai, 0, 5)) }}" required>
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai Sewa</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                    value="{{ old('tanggal_selesai', $pemesanan->tanggal_selesai) }}" required>
            </div>

            <div class="form-group">
                <label for="jam_selesai">Jam Selesai Sewa</label>
                <input type="time" name="jam_selesai" id="jam_selesai"
                    value="{{ old('jam_selesai', substr($pemesanan->jam_selesai, 0, 5)) }}" required>
            </div>

            <div class="form-group">
                <label for="total_harga">Total Harga Rental</label>
                <input type="text" id="total_harga" placeholder="Rp0" readonly>
            </div>

            <p class="info-harga" id="info_durasi">Pilih paket, tanggal, dan jam sewa.</p>

            <div class="btn-group">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <a href="{{ route('pemesanan.index') }}" class="btn-edit">Batal</a>
            </div>
        </form>
    </div>

    @include('pemesanan._script')
@endsection