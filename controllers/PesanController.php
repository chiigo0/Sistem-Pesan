<?php
// controllers/PesanController.php
require_once __DIR__ . '/../models/Pesan.php';
require_once __DIR__ . '/../models/Member.php';

class PesanController
{
    private $db;
    private $pesanModel;
    private $memberModel;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        $this->pesanModel = new Pesan($db);
        $this->memberModel = new Member($db);
    }

    // tampil daftar pesan
    public function tampil()
    {
        $pesans = $this->pesanModel->getAll();
        require __DIR__ . '/../views/templates/header.php';
        require __DIR__ . '/../views/pesan/tampil.php';
        require __DIR__ . '/../views/templates/footer.php';
    }

    // form tambah
    public function formTambah()
    {
        $members = $this->memberModel->getAll();
        require __DIR__ . '/../views/templates/header.php';
        require __DIR__ . '/../views/pesan/tambah.php';
        require __DIR__ . '/../views/templates/footer.php';
    }

    // simpan pesan
    public function simpan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $idPengirim = isset($_POST['idPengirim']) ? (int)$_POST['idPengirim'] : 0;
        $idPenerima = isset($_POST['idPenerima']) ? (int)$_POST['idPenerima'] : 0;
        $judul = trim($_POST['Judul'] ?? '');
        $text = trim($_POST['TextPesan'] ?? '');

        if ($idPengirim <= 0 || $idPenerima <= 0 || $judul === '' || $text === '') {
            header('Location: index.php?action=tambah');
            exit;
        }

        $ok = $this->pesanModel->insert([
            'idPengirim' => $idPengirim,
            'idPenerima' => $idPenerima,
            'Judul' => $judul,
            'TextPesan' => $text
        ]);

        header('Location: index.php');
        exit;
    }

    public function detail()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id <= 0) {
            header("Location: index.php");
            exit;
        }

        $pesan = $this->pesanModel->getById($id);
        if (!$pesan) {
            header("Location: index.php");
            exit;
        }

        require __DIR__ . '/../views/templates/header.php';
        require __DIR__ . '/../views/pesan/detail.php';
        require __DIR__ . '/../views/templates/footer.php';
    }

    // Tampilkan form edit
    public function formEdit()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $pesan = $this->pesanModel->getById($id);
        $members = $this->memberModel->getAll();

        if (!$pesan) {
            header("Location: index.php");
            exit;
        }

        require __DIR__ . '/../views/templates/header.php';
        require __DIR__ . '/../views/pesan/edit.php';
        require __DIR__ . '/../views/templates/footer.php';
    }

    // Proses update
    public function updatePesan()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $idPesan = isset($_POST['idPesan']) ? (int)$_POST['idPesan'] : 0;
        $idPengirim = isset($_POST['idPengirim']) ? (int)$_POST['idPengirim'] : 0;
        $idPenerima = isset($_POST['idPenerima']) ? (int)$_POST['idPenerima'] : 0;
        $judul = trim($_POST['Judul'] ?? '');
        $text = trim($_POST['TextPesan'] ?? '');

        if ($idPesan <= 0 || $idPengirim <= 0 || $idPenerima <= 0 || $judul === '' || $text === '') {
            header('Location: index.php?action=edit&id=' . $idPesan);
            exit;
        }

        $ok = $this->pesanModel->update([
            'idPesan' => $idPesan,
            'idPengirim' => $idPengirim,
            'idPenerima' => $idPenerima,
            'Judul' => $judul,
            'TextPesan' => $text
        ]);

        header('Location: index.php?action=detail&id=' . $idPesan);
        exit;
    }

    // Proses hapus
    public function hapus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $idPesan = isset($_POST['idPesan']) ? (int)$_POST['idPesan'] : 0;
        if ($idPesan > 0) {
            $this->pesanModel->delete($idPesan);
        }

        header('Location: index.php');
        exit;
    }
}