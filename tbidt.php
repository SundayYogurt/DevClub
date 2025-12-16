<tbody>
    <?php if (empty($members)): ?>
        <tr>
            <td colspan="6" class="text-center muted py-4">ไม่พบข้อมูลสมาชิก</td>
        </tr>
    <?php else: ?>
        <?php foreach ($members as $m): ?>
            <tr>
                <td>#<?php echo (int) $m['id']; ?></td>
                <td class="text-white fw-semibold"><?php echo htmlspecialchars($m['full_name']); ?></td>
                <td><?php echo htmlspecialchars($m['email']); ?></td>
                <td><?php echo htmlspecialchars($m['major']); ?></td>
                <td><?php echo htmlspecialchars($m['academic_year']); ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-warning" href="/devclub-mvc/public/members/edit/<?php echo (int) $m['id']; ?>">
                        แก้ไข
                    </a>

                    <form class="d-inline" method="POST"
                        action="/devclub-mvc/public/members/delete/<?php echo (int) $m['id']; ?>"
                        onsubmit="return confirm('ยืนยันการลบสมาชิกคนนี้?');">
                        <button class="btn btn-sm btn-danger" type="submit">ลบ</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>