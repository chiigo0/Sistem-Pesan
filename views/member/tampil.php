<section class="card">
    <div class="card-header">
        <h2>👥 Daftar Pengirim & Penerima (Member)</h2>
        <div style="display: flex; gap: 10px;">
            <a class="btn ghost" href="index.php">
                &larr; Kembali ke Pesan
            </a>
            <a class="btn" href="index.php?action=member_tambah">
                + Tambah Member Baru
            </a>
        </div>
    </div>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'used'): ?>
        <p style="color: var(--danger); background: #fee2e2; border: 1px solid var(--danger); padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">
            <span style="font-weight: 700;">Gagal menghapus!</span> Member ini masih terhubung dengan Pesan yang ada (digunakan sebagai Pengirim atau Penerima).
        </p>
    <?php endif; ?>
    <?php if (isset($_GET['success']) && $_GET['success'] == 'deleted'): ?>
        <p style="color: #059669; background: #d1fae5; border: 1px solid #059669; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">
            Member berhasil dihapus.
        </p>
    <?php endif; ?>

    <?php if (empty($members)): ?>
        <p class="muted">Belum ada member yang terdaftar saat ini.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th style="width: 250px;">Status & Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    foreach ($members as $m):
                        $is_used = $m['isUsed'] ?? false;
                    ?>
                        <tr>
                            <td><?= $i + 1;
                                $i++; ?></td>
                            <td><strong><?= htmlspecialchars($m['fullname']) ?></strong></td>
                            <td><span class="small"><?= htmlspecialchars($m['username']) ?></span></td>
                            <td><span class="small"><?= htmlspecialchars($m['email']) ?></span></td>
                            <td style="display: flex; align-items: center; gap: 8px;">
                                <?php if ($is_used): ?>
                                    <span class="small" style="color: var(--danger); font-weight: 600;">⚠️ Tidak dapat dihapus</span>
                                    <span class="small" style="color: var(--muted);">(Terhubung ke Pesan)</span>
                                <?php else: ?>
                                    <form method="post" action="index.php?action=member_hapus" onsubmit="return confirm('Yakin ingin menghapus member <?= htmlspecialchars($m['fullname']) ?>? Tindakan ini tidak dapat dibatalkan.');">
                                        <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                        <button type="submit" class="btn small danger">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>