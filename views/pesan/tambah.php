<section class="card">
    <div class="card-header">
        <h2>✏️ Kirim Pesan Baru</h2>
        <a class="btn ghost small" href="index.php">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <form method="post" action="index.php?action=simpan" class="form-card">
        <div>
            <label>Pengirim</label>
            <select name="idPengirim" required>
                <option value="">-- Pilih Pengirim --</option>
                <?php foreach ($members as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['fullname']) ?> (<?= htmlspecialchars($m['username']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Penerima</label>
            <select name="idPenerima" required>
                <option value="">-- Pilih Penerima --</option>
                <?php foreach ($members as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['fullname']) ?> (<?= htmlspecialchars($m['username']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Judul</label>
            <input type="text" name="Judul" required placeholder="Subjek atau ringkasan pesan">
        </div>

        <div>
            <label>Isi Pesan</label>
            <textarea name="TextPesan" rows="6" required placeholder="Tuliskan isi pesan selengkapnya di sini"></textarea>
        </div>

        <button type="submit" class="btn">🚀 Kirim Pesan</button>
    </form>
</section>