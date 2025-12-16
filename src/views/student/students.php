<?php
// src/views/student/students.php
// This view is rendered by StudentController::index()
// It receives $student, $q, $totalCount, $resultCount
?>

<div class="container py-4">

    <div class="mac-hero mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <p class="text-uppercase small fw-bold text-secondary mb-1">Student Management</p>
                <h1 class="mac-title h2 mb-1">ระบบจัดการสมาชิกชมรม</h1>
                <p class="mac-subtitle mb-0">เพิ่ม ลบ แก้ไข และจัดการข้อมูลนักศึกษา</p>
            </div>
            <a href="?url=student/create" class="btn mac-btn-primary">เพิ่มนักศึกษาใหม่</a>
        </div>
    </div>

    <!-- Search Form -->
    <form class="row g-2 mb-4 mac-shell p-3" method="get">
        <input type="hidden" name="url" value="student/index">
        <div class="col-12 col-md">
            <input type="text" name="q" class="form-control mac-form-control" placeholder="ค้นหาตามชื่อ หรืออีเมล..."
                value="<?= htmlspecialchars($q ?? '') ?>">
        </div>
        <div class="col-12 col-md-auto">
            <button type="submit" class="btn mac-btn-primary w-100">ค้นหา</button>
        </div>
        <?php if (!empty($q)): ?>
            <div class="col-12 col-md-auto">
                <a href="?url=student" class="btn mac-btn-secondary w-100">ล้างการค้นหา</a>
            </div>
        <?php endif; ?>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">ตารางจัดการนักศึกษาในชมรม</h2>
        <div class="mac-subtitle">
            ผลลัพธ์: <?= (int) $resultCount ?> / ทั้งหมด: <?= (int) $totalCount ?>
        </div>
    </div>


    <div class="table-responsive mac-shell p-3">
        <table class="table table-striped align-middle mac-table mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>อีเมล</th>
                    <th>ปีการศึกษา</th>
                    <th class="text-end">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($student)): ?>
                    <tr>
                        <td colspan="5" class="text-center muted py-4">
                            <?php if (!empty($q)): ?>
                                ไม่พบข้อมูลนักศึกษาที่ตรงกับ "<?= htmlspecialchars($q) ?>"
                            <?php else: ?>
                                ไม่พบข้อมูลสมาชิก
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($student as $s): ?>
                        <tr>
                            <td>#<?php echo (int) $s['studentsId']; ?></td>
                            <td class="text-black "><?php echo htmlspecialchars($s['name']); ?></td>
                            <td><?php echo htmlspecialchars($s['email']); ?></td>
                            <td><?php echo htmlspecialchars($s['years']); ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-warning"
                                    href="?url=student/edit/<?php echo (int) $s['studentsId']; ?>">
                                    แก้ไข
                                </a>

                                <form class="d-inline" method="POST"
                                    action="?url=student/delete/<?php echo (int) $s['studentsId']; ?>"
                                    onsubmit="return confirm('ยืนยันการลบสมาชิกคนนี้?');">
                                    <button class="btn btn-sm btn-danger" type="submit">ลบ</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>