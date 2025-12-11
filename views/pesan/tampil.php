<section class="card">
    <div class="card-header">
        <h2>💌 Daftar Pesan</h2>
        <div style="display: flex; gap: 10px;">
            <a class="btn ghost" href="index.php?action=member_tampil">
                👥 Kelola Member
            </a>
            <a class="btn" href="index.php?action=tambah">
                + Tulis Pesan Baru
            </a>
        </div>
    </div>

    <?php if (empty($pesans)): ?>
        <p class="muted">Belum ada pesan yang tercatat saat ini.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Judul Pesan</th>
                        <th>Pengirim</th>
                        <th>Penerima</th>
                        <th>Waktu Kirim</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesans as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <strong><?= htmlspecialchars($p['Judul']) ?></strong>
                            </td>
                            <td><span class="small"><?= htmlspecialchars($p['pengirim']) ?></span></td>
                            <td><span class="small"><?= htmlspecialchars($p['penerima']) ?></span></td>
                            <td>
                                <span class="small"><?= htmlspecialchars($p['WktPesan']) ?></span>
                            </td>
                            <td>
                                <a class="btn ghost small" href="index.php?action=detail&id=<?= $p['idPesan'] ?>">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>