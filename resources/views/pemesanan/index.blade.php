@extends('layouts.app')

@section('judul', 'Pemesanan')

@section('content')
    <!-- Informasi Pengguna -->
    <div style="background: #ffffff; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; overflow: hidden;">
        <div style="float: left; line-height: 35px; font-size: 15px; color: #1e293b;">
            Halo, <b>{{ auth()->user()->name }}</b>
        </div>
    </div>

    <!-- Header -->
    <header>
        <h1>Pengelolaan Pemesanan Rental</h1>
        <p>Catat pesanan baru, pilih paket rental, dan pantau data pemesanan pelanggan.</p>
    </header>
        <!-- Tombol ke Data Pemesanan -->
    <nav>
        <a href="#data-pemesanan">
            Lihat Data Pemesanan &rarr;
        </a>
    </nav>
    <!-- ===== FORM TAMBAH PEMESANAN (CREATE) ===== -->
    <div class="section">
        <h2>Form Pemesanan Rental Mobil</h2>

        @if (session('sukses'))
            <div class="alert-success">{{ session('sukses') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('pemesanan.store') }}">
            @csrf

            <div class="form-group">
                <label for="nama_pelanggan">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan" maxlength="100"
                    placeholder="Masukkan nama pelanggan" value="{{ old('nama_pelanggan') }}" required>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="tel" name="no_hp" id="no_hp" maxlength="20"
                    placeholder="Contoh: 081234567890" value="{{ old('no_hp') }}" required>
            </div>

            <div class="form-group">
                <label for="paket_rental">Paket Rental</label>
                <select name="paket_rental" id="paket_rental" required>
                    <option value="">Pilih Paket Rental</option>
                    @foreach ($hargaPaket as $paket => $harga)
                        <option value="{{ $paket }}"
                            {{ old('paket_rental', $paketDipilih) === $paket ? 'selected' : '' }}>
                            {{ $paket }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_sewa">Tanggal Mulai Sewa</label>
                <input type="date" name="tanggal_sewa" id="tanggal_sewa" value="{{ old('tanggal_sewa') }}" required>
            </div>

            <div class="form-group">
                <label for="jam_mulai">Jam Mulai Sewa</label>
                <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}" required>
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai Sewa</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>
            </div>

            <div class="form-group">
                <label for="jam_selesai">Jam Selesai Sewa</label>
                <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai') }}" required>
            </div>

            <div class="form-group">
                <label for="total_harga">Total Harga Rental</label>
                <input type="text" id="total_harga" placeholder="Rp0" readonly>
            </div>

            <p class="info-harga" id="info_durasi">Pilih paket, tanggal, dan jam sewa.</p>

            <div class="btn-group">
                <button type="submit" class="btn-primary">Simpan Pemesanan</button>
            </div>
        </form>
    </div>

    <!-- ===== TABEL DATA PEMESANAN (READ, UPDATE, DELETE) ===== -->
    <div class="section" id="data-pemesanan">
        <h2>Data Pemesanan</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Paket</th>
                    <th>Waktu Sewa</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $item)
                    @php [$labelStatus, $kelasStatus] = $item->status(); @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ date('d/m/Y', strtotime($item->tanggal_sewa)) }}</td>
                        <td>{{ $item->nama_pelanggan }}</td>
                        <td>{{ $item->paket_rental }}</td>
                        <td>
                            {{ substr($item->jam_mulai, 0, 5) }} s.d.
                            {{ date('d/m/Y', strtotime($item->tanggal_selesai)) }}
                            {{ substr($item->jam_selesai, 0, 5) }}
                        </td>
                        <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $kelasStatus }}">{{ $labelStatus }}</span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('pemesanan.edit', $item->id_pemesanan) }}" class="btn-edit">Edit</a>

                                @if (auth()->user()->role === 'admin')
                                    <form method="POST" action="{{ route('pemesanan.destroy', $item->id_pemesanan) }}"
                                          onsubmit="return confirm('Hapus pemesanan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">Belum ada data pemesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
        @include('pemesanan._script')
@endsection