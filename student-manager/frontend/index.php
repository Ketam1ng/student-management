<?php
require_once __DIR__ . '/../backend/db.php';
$stmt = $pdo->query("SELECT * FROM students ORDER BY id ASC");
$students = $stmt->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Student Manager</title>
<style>body{font-family:Arial;padding:20px;}table{width:100%;border-collapse:collapse;}th,td{border:1px solid #ddd;padding:8px;}th{background:#f4f4f4;}</style>
</head><body>
<h1>Quản lý sinh viên</h1>
<p><a href="create.php">+ Thêm sinh viên</a></p>
<table><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th>Địa chỉ</th><th>Hành động</th></tr>
<?php foreach($students as $s): ?>
<tr><td><?= $s['id'] ?></td><td><?= htmlspecialchars($s['fullname']) ?></td><td><?= htmlspecialchars($s['email']) ?></td><td><?= htmlspecialchars($s['phone']) ?></td><td><?= htmlspecialchars($s['address']) ?></td>
<td><a href="edit.php?id=<?= $s['id'] ?>">Sửa</a> | <a href="delete.php?id=<?= $s['id'] ?>">Xóa</a></td></tr>
<?php endforeach; ?>
</table></body></html>
