<?php
// models/Member.php
class Member
{
    private $conn;
    private $table = 'member';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    // kembalikan array semua member
    public function getAll(): array
    {
        $sql = "SELECT id, fullname, username, email FROM {$this->table} ORDER BY fullname ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ambil member by id (opsional)
    public function findById(int $id): ?array
    {
        $sql = "SELECT id, fullname, username, email FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // Insert member baru
    public function insert(array $data): bool
    {
        $sql = "INSERT INTO {$this->table} (fullname, username, email)
                VALUES (:fullname, :username, :email)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':fullname' => trim($data['fullname'] ?? ''),
            ':username' => trim($data['username'] ?? ''),
            ':email'    => trim($data['email'] ?? '')
        ]);
    }

    // Check if member is used in any message
    public function isUsed(int $id): bool
    {
        $sql = "SELECT COUNT(*) FROM pesan WHERE idPengirim = :id OR idPenerima = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }

    // Delete member
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
