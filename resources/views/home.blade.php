
@extends('layouts.app')

@section('content')

<style>
    .home-page {
        color: #142d4e;
    }

    .home-header {
        margin-bottom: 25px;
    }

    .home-header h1 {
        font-size: 25px;
        margin-bottom: 8px;
    }

    .welcome-box {
        background: #142d4e;
        color: white;
        padding: 35px;
        border-radius: 12px;
        margin-bottom: 28px;
    }

    .welcome-box small {
        color: #b8cce5;
        font-size: 12px;
        letter-spacing: 1px;
    }

    .welcome-box h2 {
        font-size: 24px;
        margin: 12px 0;
    }

    .welcome-box p {
        font-size: 14px;
        color: #d6e3f3;
        line-height: 1.7;
        max-width: 650px;
    }

    .feature-section h2 {
        font-size: 19px;
        margin-bottom: 15px;
    }

    .feature-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .feature-card {
        background: white;
        padding: 23px;
        border-radius: 12px;
        border: 1px solid #e1e8f0;
        transition: 0.2s;
    }

    .feature-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(16, 40, 76, 0.08);
    }

    .card-icon {
        font-size: 28px;
        margin-bottom: 15px;
    }

    .feature-card h3 {
        font-size: 16px;
        margin-bottom: 10px;
    }

    .feature-card p {
        font-size: 13px;
        color: #64748b;
        line-height: 1.6;
        min-height: 42px;
    }

    @media(max-width: 900px) {
        .feature-cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="home-page">

    <div class="home-header">
        <h1>Beranda</h1>
    </div>

    <div class="welcome-box">
        <h2>Selamat Datang!</h2>
        <p>
            Sistem ini membantu mempermudah pengelolaan data rental mobil,
            mulai dari pendataan kendaraan, driver, hingga informasi paket
            penyewaan dalam satu tempat.
        </p>
    </div>

    <div class="feature-section">
        <h2>Informasi Layanan</h2>

        <div class="feature-cards">

            <div class="feature-card">
                <div class="card-icon">🚘</div>
                <h3>Data Kendaraan</h3>
                <p>
                    Berisi informasi kendaraan yang digunakan
                    dalam layanan rental mobil, termasuk merk,
                    tahun pembuatan, dan tipe transmisi.
                </p>
            </div>

            <div class="feature-card">
                <div class="card-icon">👤</div>
                <h3>Data Driver</h3>
                <p>
                    Memuat informasi driver yang tersedia
                    untuk mendukung kebutuhan penyewaan
                    kendaraan.
                </p>
            </div>

            <div class="feature-card">
                <div class="card-icon">📋</div>
                <h3>Paket Sewa</h3>
                <p>
                    Menyediakan informasi pilihan layanan
                    penyewaan, seperti lepas kunci, all-in,
                    dan perjalanan luar kota.
                </p>
            </div>

        </div>
    </div>

</div>

@endsection