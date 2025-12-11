<section class="card">
    <div class="card-header">
        <h2>✍️ Edit Pesan: <?= htmlspecialchars($pesan['Judul']) ?></h2>
        <a class="btn ghost small" href="index.php?action=detail&id=<?= $pesan['idPesan'] ?>">
            &larr; Batal & Kembali
        </a>
    </div>

    <form method="post" action="index.php?action=update" class="form-card">
        <input type="hidden" name="idPesan" value="<?= $pesan['idPesan'] ?>">

        <div>
            <label>Pengirim</label>
            <select name="idPengirim" required>
                <option value="">-- Pilih Pengirim --</option>
                <?php foreach ($members as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= ($m['id'] == $pesan['idPengirim']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['fullname']) ?> (<?= htmlspecialchars($m['username']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Penerima</label>
            <select name="idPenerima" required>
                <option value="">-- Pilih Penerima --</option>
                <?php foreach ($members as $m): ?>
                    <option value="<?= $m['id'] ?>" <?= ($m['id'] == $pesan['idPenerima']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['fullname']) ?> (<?= htmlspecialchars($m['username']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Judul</label>
            <input type="text" name="Judul" required value="<?= htmlspecialchars($pesan['Judul']) ?>" placeholder="Tuliskan subjek atau judul pesan">
        </div>

        <div>
            <label>Isi Pesan</label>
            <textarea name="TextPesan" rows="6" required placeholder="Tuliskan isi pesan Anda di sini"><?= htmlspecialchars($pesan['TextPesan']) ?></textarea>
        </div>

        <button type="submit" class="btn">💾 Simpan Perubahan</button>
    </form>
</section>