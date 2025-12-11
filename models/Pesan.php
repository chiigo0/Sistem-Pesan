<?php
// models/Pesan.php
class Pesan
{
    private $conn;
    private $table = 'pesan';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    // kembalikan PDOStatement semua pesan
    public function getAll(): array
    {
        $sql = "SELECT p.idPesan, p.Judul, p.TextPesan, p.WktPesan,
                       m1.id AS idPengirim, m1.fullname AS pengirim,
                       m2.id AS idPenerima, m2.fullname AS penerima
                FROM {$this->table} p
                JOIN member m1 ON p.idPengirim = m1.id
                JOIN member m2 ON p.idPenerima = m2.id
                ORDER BY p.WktPesan DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $idPesan): ?array
    {
        $sql = "SELECT p.*, 
            m1.fullname AS pengirim,
            m2.fullname AS penerima
            FROM pesan p
            JOIN member m1 ON p.idPengirim = m1.id
            JOIN member m2 ON p.idPenerima = m2.id
            WHERE p.idPesan = :id LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $idPesan]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // insert pesan baru
    public function insert(array $data): bool
    {
        $sql = "INSERT INTO {$this->table} (idPengirim, idPenerima, Judul, TextPesan)
                VALUES (:pengirim, :penerima, :judul, :isi)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':pengirim' => (int)($data['idPengirim'] ?? 0),
            ':penerima' => (int)($data['idPenerima'] ?? 0),
            ':judul'    => trim($data['Judul'] ?? ''),
            ':isi'      => trim($data['TextPesan'] ?? '')
        ]);
    }

    // Update pesan
    public function update(array $data): bool
    {
        $sql = "UPDATE {$this->table} SET
                    idPengirim = :pengirim,
                    idPenerima = :penerima,
                    Judul = :judul,
                    TextPesan = :isi
                WHERE idPesan = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':pengirim' => (int)($data['idPengirim'] ?? 0),
            ':penerima' => (int)($data['idPenerima'] ?? 0),
            ':judul'    => trim($data['Judul'] ?? ''),
            ':isi'      => trim($data['TextPesan'] ?? ''),
            ':id'       => (int)($data['idPesan'] ?? 0)
        ]);
    }

    // Hapus pesan
    public function delete(int $idPesan): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE idPesan = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $idPesan]);
    }
}