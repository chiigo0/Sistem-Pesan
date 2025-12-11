<section class="card">
    <div class="card-header" style="flex-wrap: wrap; gap: 10px;">
        <h2>📄 Detail Pesan: <?= htmlspecialchars($pesan['Judul']) ?></h2>

        <div style="display: flex; gap: 8px;">
            <a class="btn small ghost" href="index.php">
                &larr; Kembali ke Daftar
            </a>

            <a class="btn small" href="index.php?action=edit&id=<?= $pesan['idPesan'] ?>">
                ✏️ Edit Pesan
            </a>

            <form method="post" action="index.php?action=hapus" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini? Tindakan ini tidak dapat dibatalkan.');" style="margin: 0;">
                <input type="hidden" name="idPesan" value="<?= $pesan['idPesan'] ?>">
                <button type="submit" class="btn small danger">
                    🗑️ Hapus
                </button>
            </form>
        </div>
    </div>

    <table class="table" style="margin-top: 0;">
        <tr>
            <th style="width: 120px; color: var(--muted); font-weight: 500;">Judul</th>
            <td><strong><?= htmlspecialchars($pesan['Judul']) ?></strong></td>
        </tr>
        <tr>
            <th style="color: var(--muted); font-weight: 500;">Pengirim</th>
            <td><?= htmlspecialchars($pesan['pengirim']) ?></td>
        </tr>
        <tr>
            <th style="color: var(--muted); font-weight: 500;">Penerima</th>
            <td><?= htmlspecialchars($pesan['penerima']) ?></td>
        </tr>
        <tr>
            <th style="color: var(--muted); font-weight: 500;">Waktu Kirim</th>
            <td><?= htmlspecialchars($pesan['WktPesan']) ?></td>
        </tr>
    </table>

    <div style="padding: 18px; margin-top: 20px; border: 1px solid var(--border); background: var(--secondary-light); border-radius: 8px;">
        <p style="margin-top:0; font-weight: 600; color: var(--secondary); font-size: 14px; border-bottom: 1px solid var(--border); padding-bottom: 8px;">Isi Pesan:</p>
        <div style="white-space:pre-line; line-height: 1.7; color: var(--primary); padding-top: 5px;">
            <?= htmlspecialchars($pesan['TextPesan']) ?>
        </div>
    </div>
</section>