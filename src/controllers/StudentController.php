<?php
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../models/Student.php";
require_once __DIR__ . "/../models/Major.php";

class StudentController extends Controller
{
    private Student $student;
    private Major $major;
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conn();
        $this->student = new Student();
        $this->major = new Major();
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');

        $totalCount = $this->student->countAll();

        if ($q !== '') {
            $student = $this->student->all($q);
            $resultCount = $this->student->countSearch($q);
        } else {
            $student = $this->student->all(null);
            $resultCount = $totalCount;
        }

        $this->view("student/students", [
            'student' => $student,
            'q' => $q,
            'totalCount' => $totalCount,
            'resultCount' => $resultCount,
        ]);
    }

    public function create(): void
    {
        $majors = $this->getMajors();

        $errors = [];
        $old = ['name' => '', 'email' => '', 'years' => '', 'majorId' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->sanitize($_POST);

            $errors = $this->validate($old, $majors);
            if (!$errors && $this->student->emailExists($old['email'])) {
                $errors['email'] = "อีเมลนี้ถูกใช้แล้ว";
            }

            if (!$errors) {
                $this->student->create($old);
                $this->redirect("student");
            }
        }

        $this->view("student/create", [
            'errors' => $errors,
            'old' => $old,
            'majors' => $majors,
        ]);
    }

    public function edit($id): void
    {
        $id = (int) $id;
        $majors = $this->getMajors();

        $student = $this->student->find($id);
        if (!$student) {
            http_response_code(404);
            echo "student not found";
            return;
        }

        $errors = [];
        // ให้ old มี majorId จากฐานข้อมูลด้วย
        $old = [
            'name' => $student['name'] ?? '',
            'email' => $student['email'] ?? '',
            'years' => (string) ($student['years'] ?? ''),
            'majorId' => (string) ($student['majorId'] ?? ''),
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->sanitize($_POST);

            $errors = $this->validate($old, $majors);
            if (!$errors && $this->student->emailExists($old['email'], $id)) {
                $errors['email'] = "อีเมลนี้ถูกใช้แล้ว";
            }

            if (!$errors) {
                $this->student->update($id, $old);
                $this->redirect("student");
            }
        }

        $this->view("student/edit", [
            'errors' => $errors,
            'old' => $old,
            'id' => $id,
            'majors' => $majors,
        ]);
    }

    public function delete($id): void
    {
        $id = (int) $id;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Method Not Allowed";
            return;
        }

        $this->student->delete($id);
        $this->redirect("student");
    }

    /**
     * ดึงรายการสาขาจากตาราง major
     * return: [majorId => majorName]
     */
    private function getMajors(): array
    {
        $stmt = $this->db->query("SELECT majorId, majorName FROM major ORDER BY majorName ASC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $majors = [];
        foreach ($rows as $r) {
            $majors[(int) $r['majorId']] = $r['majorName'];
        }
        return $majors;
    }

    private function sanitize(array $input): array
    {
        return [
            'name' => trim($input['name'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'years' => trim($input['years'] ?? ''),
            'majorId' => trim($input['majorId'] ?? ''),
        ];
    }

    private function validate(array $data, array $majors): array
    {
        $errors = [];

        if ($data['name'] === '' || mb_strlen($data['name']) < 3) {
            $errors['name'] = "กรุณากรอกชื่อ-นามสกุล (อย่างน้อย 3 ตัวอักษร)";
        }

        if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "รูปแบบอีเมลไม่ถูกต้อง";
        }

        if ($data['years'] === '' || !ctype_digit((string) $data['years'])) {
            $errors['years'] = "ปีการศึกษาต้องเป็นตัวเลข (พ.ศ.)";
        } else {
            $year = (int) $data['years'];
            if ($year < 2500 || $year > 2700) {
                $errors['years'] = "ปีการศึกษาไม่สมเหตุสมผล (เช่น 2566)";
            }
        }

        // majorId ต้องถูกเลือก และต้องมีอยู่จริงในตาราง major
        if ($data['majorId'] === '' || !ctype_digit((string) $data['majorId'])) {
            $errors['majorId'] = "กรุณาเลือกสาขาที่ศึกษา";
        } else {
            $mid = (int) $data['majorId'];
            if (!array_key_exists($mid, $majors)) {
                $errors['majorId'] = "สาขาที่เลือกไม่ถูกต้อง";
            }
        }

        return $errors;
    }
}
