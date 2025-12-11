<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/PesanController.php';
require_once __DIR__ . '/controllers/MemberController.php';

$dbObj = new Database();
$db = $dbObj->getConnection();

$controller = new PesanController($db);
$memberController = new MemberController($db);

$action = $_GET['action'] ?? 'tampil';

switch ($action) {

    // --- PESAN (CRUD) ---
    case 'tambah':
        $controller->formTambah();
        break;

    case 'simpan':
        $controller->simpan();
        break;

    case 'detail':
        $controller->detail();
        break;

    case 'edit':
        $controller->formEdit();
        break;

    case 'update':
        $controller->updatePesan();
        break;

    case 'hapus':
        $controller->hapus();
        break;

    // --- MEMBER (CRUD) ---
    case 'member_tampil': // Tampilkan daftar member
        $memberController->tampil();
        break;

    case 'member_tambah': // Tampilkan form tambah member
        $memberController->formTambah();
        break;

    case 'member_simpan': // Proses simpan member
        $memberController->simpan();
        break;

    case 'member_hapus': // Proses hapus member
        $memberController->hapus();
        break;

    default:
        $controller->tampil();
        break;
}