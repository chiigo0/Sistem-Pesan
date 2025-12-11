<section class="card">
    <div class="card-header">
        <h2>👤 Tambah Pengirim/Penerima Baru</h2>
        <a class="btn ghost small" href="index.php?action=member_tampil">
            &larr; Kembali ke Daftar Member
        </a>
    </div>

    <form method="post" action="index.php?action=member_simpan" class="form-card">

        <div>
            <label>Nama Lengkap (Fullname)</label>
            <input type="text" name="fullname" required placeholder="Contoh: Budi Santoso">
        </div>

        <div>
            <label>Username</label>
            <input type="text" name="username" required placeholder="Contoh: budi_s">
        </div>

        <div>
            <label>Email</label>
            <input type="text" name="email" required placeholder="Contoh: budi@mail.com">
        </div>

        <button type="submit" class="btn">💾 Simpan Member Baru</button>
    </form>
</section>