<?php

require_once __DIR__ . "/../config/db.php";

class Student
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
    }

    /**
     * ดึงรายการนักศึกษา (join สาขา)
     * - ถ้ามี $search จะค้นหาใน name, email, years, majorName
     */
    public function all(?string $search = null): array
    {
        $sql = "SELECT
                    s.studentsId,
                    s.name,
                    s.email,
                    s.years,
                    s.majorId,
                    m.majorName
                FROM students s
                LEFT JOIN major m ON m.majorId = s.majorId";

        $params = [];

        if ($search !== null && trim($search) !== '') {
            $q = trim($search);

            $sql .= " WHERE (s.name LIKE :q OR s.email LIKE :q OR m.majorName LIKE :q";
            $params[':q'] = "%{$q}%";

            // ถ้าค้นหาเป็นตัวเลข ให้ match years แบบตรง ๆ (ไม่ใช้ LIKE กับ int)
            if (ctype_digit($q)) {
                $sql .= " OR s.years = :y";
                $params[':y'] = (int) $q;
            }

            $sql .= ")";
        }

        $sql .= " ORDER BY s.studentsId DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT
                    s.studentsId,
                    s.name,
                    s.email,
                    s.years,
                    s.majorId,
                    m.majorName
                FROM students s
                LEFT JOIN major m ON m.majorId = s.majorId
                WHERE s.studentsId = :id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): void
    {
        $sql = "INSERT INTO students (name, email, years, majorId)
                VALUES (:name, :email, :years, :majorId)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':years' => (int) $data['years'],
            ':majorId' => (int) $data['majorId'],
        ]);
    }

    public function update(int $id, array $data): void
    {
        $sql = "UPDATE students
                SET name = :name,
                    email = :email,
                    years = :years,
                    majorId = :majorId
                WHERE studentsId = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':years' => (int) $data['years'],
            ':majorId' => (int) $data['majorId'],
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM students WHERE studentsId = :id");
        $stmt->execute([':id' => $id]);
    }

    public function emailExists(string $email, ?int $ignoreId = null): bool
    {
        if ($ignoreId) {
            $stmt = $this->db->prepare("
                SELECT studentsId
                FROM students
                WHERE email = :email AND studentsId != :id
                LIMIT 1
            ");
            $stmt->execute([':email' => $email, ':id' => $ignoreId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT studentsId
                FROM students
                WHERE email = :email
                LIMIT 1
            ");
            $stmt->execute([':email' => $email]);
        }
        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function countAll(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS c FROM students");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) ($row['c'] ?? 0);
    }

    public function countSearch(string $search): int
    {
        $q = trim($search);

        $sql = "SELECT COUNT(*) AS c
                FROM students s
                LEFT JOIN major m ON m.majorId = s.majorId
                WHERE (s.name LIKE :q OR s.email LIKE :q OR m.majorName LIKE :q";

        $params = [':q' => "%{$q}%"];

        if (ctype_digit($q)) {
            $sql .= " OR s.years = :y";
            $params[':y'] = (int) $q;
        }

        $sql .= ")";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) ($row['c'] ?? 0);
    }
}
