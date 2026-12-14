@extends('layouts.app')

@section('content')

    <style>
        :root {
            --navy: #10284c;
            --navy-dark: #071a33;
            --blue: #2868b3;
            --blue-light: #edf5ff;
            --background: #f2f6fb;
            --white: #ffffff;
            --text: #203653;
            --muted: #7b8ca3;
            --border: #e1e9f3;
            --green: #07865c;
            --red: #d94848;
        }

        .driver-page {
            max-width: 1250px;
            margin: auto;
            padding: 32px 24px;
        }

        .driver-header {
            background: var(--navy);
            color: var(--white);
            padding: 28px 30px;
            border-radius: 12px;
            margin-bottom: 24px;
        }

        .driver-header h1 {
            margin: 0;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .driver-header p {
            margin: 8px 0 0;
            color: #d4e3f6;
            font-size: 14px;
        }

        .driver-section {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(16, 40, 76, .04);
        }

        .section-heading {
            margin-bottom: 22px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 18px;
            color: var(--navy);
        }

        .section-heading p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .form-control {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: #f8fafd;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(40, 104, 179, .10);
        }

        textarea.form-control {
            resize: vertical;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 22px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 17px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: var(--navy);
            color: white;
        }

        .btn-primary:hover {
            background: var(--navy-dark);
        }

        .btn-secondary {
            background: var(--blue-light);
            color: var(--navy);
            border-color: #d8e8fb;
        }

        .btn-secondary:hover {
            background: #dcecff;
        }

        .btn-edit {
            background: var(--blue-light);
            color: var(--blue);
            border-color: #d8e8fb;
        }

        .btn-edit:hover {
            background: #dcecff;
        }

        .btn-delete {
            background: #fff0f0;
            color: var(--red);
            border-color: #f5d5d5;
        }

        .btn-delete:hover {
            background: #ffe2e2;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #eaf8f1;
            color: var(--green);
            border: 1px solid #ccebdc;
        }

        .alert-error {
            background: #fff0f0;
            color: #b83232;
            border: 1px solid #f5d5d5;
        }

        .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .toolbar-filters {
            display: flex;
            gap: 9px;
            flex-wrap: wrap;
        }

        .toolbar-filters .form-control {
            min-width: 190px;
            width: auto;
        }

        .total-driver {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 12px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .driver-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .driver-table th {
            padding: 13px 12px;
            background: #edf3fa;
            color: var(--navy);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 1px solid var(--border);
        }

        .driver-table td {
            padding: 15px 12px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }

        .driver-table tbody tr:hover {
            background: #f7faff;
        }

        .driver-name {
            font-weight: 600;
            color: var(--navy);
        }

        .driver-note,
        .muted-text {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.5;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: var(--blue-light);
            color: var(--blue);
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 7px;
        }

        .action-buttons .btn {
            padding: 7px 11px;
            font-size: 11px;
        }

        .empty-state,
        .no-results {
            padding: 30px 15px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        .driver-footer {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 12px;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 650px) {
            .driver-page {
                padding: 18px 13px;
            }

            .driver-header {
                padding: 22px;
            }

            .driver-header h1 {
                font-size: 21px;
            }

            .driver-section {
                padding: 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .btn {
                width: 100%;
            }

            .toolbar-filters {
                width: 100%;
                flex-direction: column;
            }

            .toolbar-filters .form-control {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <main class="driver-page">

        <header class="driver-header">
            <h1>Profil Driver</h1>
            <p>Manajemen data dan informasi pengemudi rental mobil.</p>
        </header>

        {{-- FORM INPUT DRIVER --}}
        <section class="driver-section">

            <div class="section-heading">
                <h2>Form Input Driver</h2>
                <p>Tambahkan data dan informasi pengemudi.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali data yang kamu masukkan:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('drivers.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label for="nama">Nama Driver *</label>
                        <input
                            id="nama"
                            name="nama"
                            type="text"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama driver"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="nomor_sim">Nomor SIM Aktif *</label>
                        <input
                            id="nomor_sim"
                            name="nomor_sim"
                            type="text"
                            value="{{ old('nomor_sim') }}"
                            placeholder="Masukkan nomor SIM"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="exp_sim">Masa Berlaku SIM *</label>
                        <input
                            id="exp_sim"
                            name="exp_sim"
                            type="date"
                            value="{{ old('exp_sim') }}"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="kontak">Nomor Kontak / Telepon *</label>
                        <input
                            id="kontak"
                            name="kontak"
                            type="text"
                            value="{{ old('kontak') }}"
                            placeholder="Masukkan nomor telepon"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="status">Status Keaktifan *</label>
                        <select
                            id="status"
                            name="status"
                            class="form-control"
                            required
                        >
                            <option value="Aktif" @selected(old('status') === 'Aktif')>
                                Aktif (Tersedia)
                            </option>
                            <option value="Sedang Bertugas" @selected(old('status') === 'Sedang Bertugas')>
                                Sedang Bertugas
                            </option>
                            <option value="Non-Aktif" @selected(old('status') === 'Non-Aktif')>
                                Non-Aktif
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan Profil / Keahlian</label>
                        <textarea
                            id="catatan"
                            name="catatan"
                            rows="2"
                            placeholder="Contoh: Menguasai rute Jawa-Bali"
                            class="form-control"
                        >{{ old('catatan') }}</textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan Data
                    </button>

                    <button type="reset" class="btn btn-secondary">
                        Reset
                    </button>
                </div>
            </form>
        </section>

        {{-- DAFTAR DRIVER --}}
        <section class="driver-section">

            <div class="table-toolbar">
                <div class="section-heading" style="margin-bottom: 0;">
                    <h2>Daftar Driver & Pengemudi</h2>
                    <p>Kelola status keaktifan, kontak, dan nomor SIM driver.</p>
                </div>

                <div class="toolbar-filters">
                    <input
                        id="searchDriver"
                        type="search"
                        placeholder="Cari nama atau SIM..."
                        class="form-control"
                    >

                    <select id="filterStatus" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="sedang bertugas">Sedang Bertugas</option>
                        <option value="non-aktif">Non-Aktif</option>
                    </select>
                </div>
            </div>

            <div class="total-driver">
                Total driver: <strong id="totalDriver">{{ $drivers->count() }}</strong>
            </div>

            <div class="table-wrapper">
                <table class="driver-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama & Profil</th>
                            <th>Nomor SIM / Exp</th>
                            <th>Kontak</th>
                            <th>Status</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="driverTable">
                        @forelse ($drivers as $driver)

                            <tr
                                class="driver-row"
                                data-search="{{ strtolower($driver->nama . ' ' . $driver->nomor_sim . ' ' . $driver->kontak . ' ' . $driver->catatan) }}"
                                data-status="{{ strtolower($driver->status) }}"
                            >

                                <td class="row-number">{{ $loop->iteration }}</td>

                                <td>
                                    <span class="driver-name">{{ $driver->nama }}</span>
                                    <span class="driver-note">
                                        {{ $driver->catatan ?: 'Belum ada catatan profil.' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $driver->nomor_sim }}
                                    <span class="muted-text">
                                        Exp:
                                        {{ $driver->exp_sim ? \Carbon\Carbon::parse($driver->exp_sim)->format('Y-m-d') : '-' }}
                                    </span>
                                </td>

                                <td>{{ $driver->kontak }}</td>

                                <td>
                                    <span class="status-badge">
                                        {{ $driver->status }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('drivers.edit', $driver->id) }}"
                                            class="btn btn-edit"
                                        >
                                            Edit
                                        </a>

                                        @if(auth()->check() && auth()->user()->role === 'admin')
                                            <form
                                                action="{{ route('drivers.destroy', $driver->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data driver ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-delete"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-state">
                                    Belum ada data driver.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>

                <p id="noResults" class="no-results hidden">
                    Driver tidak ditemukan.
                </p>
            </div>

        </section>

    </main>

    <script>
        const searchInput = document.getElementById('searchDriver');
        const statusFilter = document.getElementById('filterStatus');
        const rows = Array.from(document.querySelectorAll('.driver-row'));
        const totalDriver = document.getElementById('totalDriver');
        const noResults = document.getElementById('noResults');

        function filterDrivers() {
            const keyword = searchInput.value.toLowerCase().trim();
            const selectedStatus = statusFilter.value.toLowerCase();

            let visibleCount = 0;

            rows.forEach((row) => {
                const searchText = row.dataset.search || '';
                const status = row.dataset.status || '';

                const matchesSearch = searchText.includes(keyword);
                const matchesStatus = !selectedStatus || status === selectedStatus;
                const visible = matchesSearch && matchesStatus;

                row.classList.toggle('hidden', !visible);

                if (visible) {
                    visibleCount++;

                    row.querySelector('.row-number').textContent = visibleCount;
                }
            });

            totalDriver.textContent = visibleCount;
            noResults.classList.toggle('hidden', visibleCount !== 0);
        }

        searchInput.addEventListener('input', filterDrivers);
        statusFilter.addEventListener('change', filterDrivers);
    </script>
    
@endsection
