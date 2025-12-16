<?php

require_once __DIR__ . "/../config/db.php";

class Major
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    public function all(?string $search = null): array
    {
        if ($search !== null && trim($search) !== '') {
            $sql = "SELECT majorId, majorName
                    FROM major
                    WHERE majorName LIKE :q
                    ORDER BY majorId DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':q' => "%" . trim($search) . "%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $stmt = $this->db->query("SELECT majorId, majorName FROM major ORDER BY majorId DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT majorId, majorName FROM major WHERE majorId = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): void
    {
        $sql = "INSERT INTO major (majorName) VALUES (:majorName)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':majorName' => $data['majorName'],
        ]);
    }

    public function update(int $id, array $data): void
    {
        $sql = "UPDATE major SET majorName = :majorName WHERE majorId = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':majorName' => $data['majorName'],
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM major WHERE majorId = :id");
        $stmt->execute([':id' => $id]);
    }

    public function nameExists(string $majorName, ?int $ignoreId = null): bool
    {
        if ($ignoreId) {
            $stmt = $this->db->prepare("
                SELECT majorId FROM major
                WHERE majorName = :name AND majorId != :id
                LIMIT 1
            ");
            $stmt->execute([':name' => $majorName, ':id' => $ignoreId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT majorId FROM major
                WHERE majorName = :name
                LIMIT 1
            ");
            $stmt->execute([':name' => $majorName]);
        }

        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS c FROM major");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) ($row['c'] ?? 0);
    }

    public function countSearch(string $search): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) AS c FROM major WHERE majorName LIKE :q");
        $stmt->execute([':q' => "%" . trim($search) . "%"]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) ($row['c'] ?? 0);
    }

    /**
     * ใช้ก่อนลบ: เช็คมีนักศึกษาอ้างอิงสาขานี้อยู่ไหม (FK)
     */
    public function hasStudents(int $majorId): bool
    {
        $stmt = $this->db->prepare("SELECT 1 FROM students WHERE majorId = :id LIMIT 1");
        $stmt->execute([':id' => $majorId]);
        return (bool) $stmt->fetchColumn();
    }
}
