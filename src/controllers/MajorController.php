<?php
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../models/Major.php";

class MajorController extends Controller
{
    private Major $major;

    public function __construct()
    {
        $this->major = new Major();
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');

        $totalCount = $this->major->countAll();

        if ($q !== '') {
            $majors = $this->major->all($q);
            $resultCount = $this->major->countSearch($q);
        } else {
            $majors = $this->major->all(null);
            $resultCount = $totalCount;
        }

        $this->view("major/index", [
            'majors' => $majors,
            'q' => $q,
            'totalCount' => $totalCount,
            'resultCount' => $resultCount,
        ]);
    }

    public function create(): void
    {
        $errors = [];
        $old = ['majorName' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->sanitize($_POST);

            $errors = $this->validate($old);

            if (!$errors && $this->major->nameExists($old['majorName'])) {
                $errors['majorName'] = "ชื่อสาขานี้มีอยู่แล้ว";
            }

            if (!$errors) {
                $this->major->create($old);
                $this->redirect("major");
            }
        }

        $this->view("major/create", [
            'errors' => $errors,
            'old' => $old,
        ]);
    }

    public function edit($id): void
    {
        $id = (int) $id;
        $row = $this->major->find($id);
        if (!$row) {
            http_response_code(404);
            echo "major not found";
            return;
        }

        $errors = [];
        $old = $row;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->sanitize($_POST);

            $errors = $this->validate($old);

            if (!$errors && $this->major->nameExists($old['majorName'], $id)) {
                $errors['majorName'] = "ชื่อสาขานี้มีอยู่แล้ว";
            }

            if (!$errors) {
                $this->major->update($id, $old);
                $this->redirect("major");
            }
        }

        $this->view("major/edit", [
            'errors' => $errors,
            'old' => $old,
            'id' => $id,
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

        // กันลบถ้ามีนักศึกษาอ้างอิงอยู่
        if ($this->major->hasStudents($id)) {
            // แล้วแต่คุณจะ redirect พร้อม flash msg หรือแสดงข้อความตรงๆ
            http_response_code(409);
            echo "ลบไม่ได้: ยังมีนักศึกษาอยู่ในสาขานี้";
            return;
        }

        $this->major->delete($id);
        $this->redirect("major");
    }

    private function sanitize(array $input): array
    {
        return [
            'majorName' => trim($input['majorName'] ?? ''),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['majorName'] === '' || mb_strlen($data['majorName']) < 2) {
            $errors['majorName'] = "กรุณากรอกชื่อสาขา (อย่างน้อย 2 ตัวอักษร)";
        }

        return $errors;
    }
}
