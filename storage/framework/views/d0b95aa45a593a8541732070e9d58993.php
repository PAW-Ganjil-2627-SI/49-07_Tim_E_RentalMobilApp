<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">

    <style>
        body {
            margin: 0;
            padding: 0;
            background: var(--background);
        }

        /* Tombol untuk membuka dan menutup sidebar */
        #menu-toggle {
            display: none;
        }

        /* Sidebar */
        .sidebar {
            width: 70px;
            height: calc(100vh - 32px);
            position: fixed;
            top: 16px;
            left: 16px;
            background: var(--navy);
            border-radius: 12px;
            padding: 18px 10px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: width 0.3s ease;
            z-index: 100;
        }

        /* Tombol garis tiga */
        .menu-button {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            margin: 0 0 25px 0;
            padding-left: 5px;
            color: white;
            font-size: 23px;
            cursor: pointer;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .menu-button:hover {
            background: #1a365d;
        }

        /* Judul sidebar */
        .sidebar h2 {
            font-size: 17px;
            color: white;
            white-space: nowrap;
            margin: 0 0 25px 8px;
            opacity: 0;
            transition: opacity 0.2s;
        }

        /* Menu */
        .sidebar a {
            width: 210px;
            min-height: 48px;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px;
            margin-bottom: 8px;
            color: #d6e3f3;
            text-decoration: none;
            border-radius: 8px;
            white-space: nowrap;
            font-weight: 600;
            border-left: 3px solid transparent;
            transition: background 0.2s ease;
        }

        /* Efek hover */
        .sidebar a:hover {
            background: #1a365d;
            color: white;
        }

        /* Menu aktif */
        .sidebar a.active {
            background: #203b60;
            color: white;
            border-left: 3px solid #a9c7e8;
        }

        /* Ikon menu */
        .menu-icon {
            width: 28px;
            min-width: 28px;
            text-align: center;
            font-size: 19px;
        }

        /* Tulisan menu */
        .menu-text,
        .logout-text {
            opacity: 0;
            transition: opacity 0.2s;
        }

        /* Logout */
        .sidebar form {
            width: 210px;
            margin-top: auto;
        }

        .sidebar button {
            width: 100%;
            color: white;
            background: transparent;
            border: 1px solid #7890ad;
        }

        .sidebar button:hover {
            background: var(--red);
            border-color: var(--red);
        }

        /* SIDEBAR SAAT MENGECIL */
        #menu-toggle:not(:checked) ~ .sidebar h2,
        #menu-toggle:not(:checked) ~ .sidebar a,
        #menu-toggle:not(:checked) ~ .sidebar form {
            display: none;
        }

        /* SIDEBAR SAAT MELEBAR */
        #menu-toggle:checked ~ .sidebar {
            width: 230px;
        }

        #menu-toggle:checked ~ .sidebar h2 {
            opacity: 1;
        }

        #menu-toggle:checked ~ .sidebar a {
            display: flex;
        }

        #menu-toggle:checked ~ .sidebar form {
            display: block;
        }

        #menu-toggle:checked ~ .sidebar .menu-text,
        #menu-toggle:checked ~ .sidebar .logout-text {
            opacity: 1;
        }

        /* Konten utama */
        .main {
            margin-left: 110px;
            padding: 32px 4%;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Konten bergeser saat sidebar melebar */
        #menu-toggle:checked ~ .main {
            margin-left: 270px;
        }

        /* Tampilan layar kecil */
        @media (max-width: 768px) {
            .sidebar {
                left: 8px;
                top: 8px;
                height: calc(100vh - 16px);
            }

            .main {
                margin-left: 90px;
                padding: 20px 12px;
            }

            #menu-toggle:checked ~ .main {
                margin-left: 250px;
            }
        }
    </style>
</head>

<body>

    <input type="checkbox" id="menu-toggle">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- Tombol menu -->
        <label for="menu-toggle" class="menu-button">
            ☰
        </label>

        <!-- Home -->
        <a href="<?php echo e(route('home')); ?>"
           class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
            <span class="menu-icon">⌂</span>
            <span class="menu-text">Home</span>
        </a>

        <!-- Data Kendaraan -->
        <a href="<?php echo e(route('kendaraan.index')); ?>"
           class="<?php echo e(request()->routeIs('kendaraan.*') ? 'active' : ''); ?>">
            <span class="menu-icon">▣</span>
            <span class="menu-text">Data Kendaraan</span>
        </a>

        <!-- Data Driver -->
        <a href="<?php echo e(route('drivers.index')); ?>"
           class="<?php echo e(request()->routeIs('drivers.*') ? 'active' : ''); ?>">
            <span class="menu-icon">♙</span>
            <span class="menu-text">Data Driver</span>
        </a>

        <!-- Paket Sewa -->
        <a href="<?php echo e(route('pemesanan.index')); ?>"
           class="<?php echo e(request()->routeIs('pemesanan.*') ? 'active' : ''); ?>">
            <span class="menu-icon">▤</span>
            <span class="menu-text">Paket Sewa</span>
        </a>

        <!-- Logout -->
        <form action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <button type="submit">
                <span class="logout-text">Logout</span>
            </button>
        </form>

    </aside>

    <!-- KONTEN HALAMAN -->
    <main class="main">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

</body>
</html><?php /**PATH C:\laragon\www\WAD_TOPA_Sistem-Informasi-Rental-Mobil_SI4907\resources\views/layouts/app.blade.php ENDPATH**/ ?>