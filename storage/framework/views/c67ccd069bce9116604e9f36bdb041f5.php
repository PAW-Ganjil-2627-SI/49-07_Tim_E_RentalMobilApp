<?php $__env->startSection('judul', 'Pemesanan'); ?>

<?php $__env->startSection('content'); ?>
    <!-- ===== FORM TAMBAH PEMESANAN (CREATE) ===== -->
    <div class="section">
        <h2>Form Pemesanan Rental Mobil</h2>

        <?php if(session('sukses')): ?>
            <div class="alert-success"><?php echo e(session('sukses')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert-error"><?php echo e($errors->first()); ?></div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('pemesanan.store')); ?>">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label for="nama_pelanggan">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="nama_pelanggan" maxlength="100"
                    placeholder="Masukkan nama pelanggan" value="<?php echo e(old('nama_pelanggan')); ?>" required>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="tel" name="no_hp" id="no_hp" maxlength="20"
                    placeholder="Contoh: 081234567890" value="<?php echo e(old('no_hp')); ?>" required>
            </div>

            <div class="form-group">
                <label for="paket_rental">Paket Rental</label>
                <select name="paket_rental" id="paket_rental" required>
                    <option value="">Pilih Paket Rental</option>
                    <?php $__currentLoopData = $hargaPaket; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paket => $harga): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($paket); ?>"
                            <?php echo e(old('paket_rental', $paketDipilih) === $paket ? 'selected' : ''); ?>>
                            <?php echo e($paket); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_sewa">Tanggal Mulai Sewa</label>
                <input type="date" name="tanggal_sewa" id="tanggal_sewa" value="<?php echo e(old('tanggal_sewa')); ?>" required>
            </div>

            <div class="form-group">
                <label for="jam_mulai">Jam Mulai Sewa</label>
                <input type="time" name="jam_mulai" id="jam_mulai" value="<?php echo e(old('jam_mulai')); ?>" required>
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai Sewa</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="<?php echo e(old('tanggal_selesai')); ?>" required>
            </div>

            <div class="form-group">
                <label for="jam_selesai">Jam Selesai Sewa</label>
                <input type="time" name="jam_selesai" id="jam_selesai" value="<?php echo e(old('jam_selesai')); ?>" required>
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
    <div class="section">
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
                <?php $__empty_1 = true; $__currentLoopData = $daftar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php [$labelStatus, $kelasStatus] = $item->status(); ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e(date('d/m/Y', strtotime($item->tanggal_sewa))); ?></td>
                        <td><?php echo e($item->nama_pelanggan); ?></td>
                        <td><?php echo e($item->paket_rental); ?></td>
                        <td>
                            <?php echo e(substr($item->jam_mulai, 0, 5)); ?> s.d.
                            <?php echo e(date('d/m/Y', strtotime($item->tanggal_selesai))); ?>

                            <?php echo e(substr($item->jam_selesai, 0, 5)); ?>

                        </td>
                        <td>Rp<?php echo e(number_format($item->total_harga, 0, ',', '.')); ?></td>
                        <td>
                            <span class="badge <?php echo e($kelasStatus); ?>"><?php echo e($labelStatus); ?></span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="<?php echo e(route('pemesanan.edit', $item->id_pemesanan)); ?>" class="btn-edit">Edit</a>

                                <?php if(auth()->user()->role === 'admin'): ?>
                                    <form method="POST" action="<?php echo e(route('pemesanan.destroy', $item->id_pemesanan)); ?>"
                                          onsubmit="return confirm('Hapus pemesanan ini?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn-delete">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="empty-state">Belum ada data pemesanan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\WAD_TOPA_Sistem-Informasi-Rental-Mobil_SI4907\resources\views/pemesanan/index.blade.php ENDPATH**/ ?>