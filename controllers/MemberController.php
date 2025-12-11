<?php
// controllers/MemberController.php
require_once __DIR__ . '/../models/Member.php';

class MemberController
{
    private $db;
    private $memberModel;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->memberModel = new Member($db);
    }

    // Tampilkan daftar member (Pusat Pengelolaan Member)
    public function tampil()
    {
        $members = $this->memberModel->getAll();

        // Cek status penggunaan untuk setiap member (agar aman saat dihapus)
        foreach ($members as &$member) {
            $member['isUsed'] = $this->memberModel->isUsed($member['id']);
        }
        unset($member);

        require __DIR__ . '/../views/templates/header.php';
        require __DIR__ . '/../views/member/tampil.php';
        require __DIR__ . '/../views/templates/footer.php';
    }

    // Tampilkan form tambah member
    public function formTambah()
    {
        require __DIR__ . '/../views/templates/header.php';
        require __DIR__ . '/../views/member/tambah.php';
        require __DIR__ . '/../views/templates/footer.php';
    }

    // Simpan member baru
    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=member_tambah');
            exit;
        }

        $ok = $this->memberModel->insert([
            'fullname' => $_POST['fullname'] ?? '',
            'username' => $_POST['username'] ?? '',
            'email'    => $_POST['email'] ?? ''
        ]);

        // Redirect ke halaman daftar member
        header('Location: index.php?action=member_tampil');
        exit;
    }

    // Hapus member
    public function hapus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=member_tampil');
            exit;
        }

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if ($id <= 0) {
            header('Location: index.php?action=member_tampil');
            exit;
        }

        // Cek keterikatan sebelum menghapus
        if ($this->memberModel->isUsed($id)) {
            // Jika terpakai, tampilkan pesan error melalui GET param
            header('Location: index.php?action=member_tampil&error=used');
            exit;
        }

        $this->memberModel->delete($id);

        header('Location: index.php?action=member_tampil&success=deleted');
        exit;
    }
}