<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="glass p-3 p-md-4">

    <div class="mb-3">
        <div class="h5 text-white mb-0">เพิ่มสมาชิกใหม่</div>
        <div class="muted small">กรอกข้อมูลให้ครบ ระบบจะตรวจสอบรูปแบบอีเมลและปีการศึกษา</div>
    </div>

    <form method="POST" class="row g-3">
        <div class="col-12 col-md-6">
            <label class="form-label text-white">ชื่อ-นามสกุล</label>
            <input class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" name="name"
                value="<?php echo htmlspecialchars($old['name']); ?>" placeholder="เช่น นายสมชาย ใจดี">
            <div class="invalid-feedback"><?php echo $errors['name'] ?? ''; ?></div>
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label text-white">อีเมล</label>
            <input class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" name="email"
                value="<?php echo htmlspecialchars($old['email']); ?>" placeholder="name@example.com">
            <div class="invalid-feedback"><?php echo $errors['email'] ?? ''; ?></div>
        </div>
        <div class="col-12 col-md-6">
            <label class="form-label text-white">สาขาวิชา</label>
            <select class="form-select <?php echo isset($errors['majorId']) ? 'is-invalid' : ''; ?>" name="majorId">
                <option value="" disabled <?php echo ($old['majorId'] ?? '') === '' ? 'selected' : ''; ?>>-- เลือกสาขา --</option>
                <?php foreach ($majors as $id => $name): ?>
                    <option value="<?php echo $id; ?>" <?php echo (int)($old['majorId'] ?? 0) === $id ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?php echo $errors['majorId'] ?? ''; ?></div>
        </div>


        <div class="col-12 col-md-6">
            <label class="form-label text-white">ปีการศึกษา (พ.ศ.)</label>
            <input class="form-control <?php echo isset($errors['years']) ? 'is-invalid' : ''; ?>" name="years"
                value="<?php echo htmlspecialchars($old['years']); ?>" placeholder="เช่น 2568">
            <div class="invalid-feedback"><?php echo $errors['years'] ?? ''; ?></div>
        </div>

        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary" type="submit">บันทึก</button>
            <a class="btn btn-outline-light" href="/devclub-mvc/public/members">กลับ</a>
        </div>
    </form>
</div>