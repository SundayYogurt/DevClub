<div class="glass p-3 p-md-4">
    <div class="mb-3">
        <div class="h5 text-white mb-0">แก้ไขสมาชิก #<?php echo (int) $id; ?></div>
        <div class="muted small">แก้ไขข้อมูลแล้วกดบันทึก</div>
    </div>

    <form method="POST" class="row g-3">
        <div class="col-12 col-md-6">
            <label class="form-label text-white">ชื่อ-นามสกุล</label>
            <input class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" name="name"
                value="<?php echo htmlspecialchars($old['name']); ?>">
            <div class="invalid-feedback"><?php echo $errors['name'] ?? ''; ?></div>
        </div>

        <div class="col-12 col-md-6">
            <label class="form-label text-white">อีเมล</label>
            <input class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" name="email"
                value="<?php echo htmlspecialchars($old['email']); ?>">
            <div class="invalid-feedback"><?php echo $errors['email'] ?? ''; ?></div>
        </div>


        <div class="col-12 col-md-6">
            <label class="form-label text-white">ปีการศึกษา (พ.ศ.)</label>
            <input class="form-control <?php echo isset($errors['years']) ? 'is-invalid' : ''; ?>" name="years"
                value="<?php echo htmlspecialchars($old['years']); ?>">
            <div class="invalid-feedback"><?php echo $errors['years'] ?? ''; ?></div>
        </div>

        <div class="col-12 d-flex gap-2">
            <button class="btn btn-warning" type="submit">อัปเดต</button>
            <a class="btn btn-outline-light" href="/devclub-mvc/public/members">กลับ</a>
        </div>
    </form>
</div>