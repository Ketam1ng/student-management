<?php
require_once __DIR__ . '/../backend/db.php';
$id=$_GET['id']??0;
$stmt=$pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$s=$stmt->fetch();
if(!$s) die("Không tìm thấy");
if($_SERVER['REQUEST_METHOD']==='POST'){
  $stmt=$pdo->prepare("UPDATE students SET fullname=?,email=?,phone=?,address=? WHERE id=?");
  $stmt->execute([$_POST['fullname'],$_POST['email'],$_POST['phone'],$_POST['address'],$id]);
  header("Location: index.php");
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Sửa sinh viên</title></head><body>
<h1>Sửa sinh viên</h1>
<form method="post">
  Họ tên: <input name="fullname" value="<?= htmlspecialchars($s['fullname']) ?>"><br>
  Email: <input name="email" value="<?= htmlspecialchars($s['email']) ?>"><br>
  Điện thoại: <input name="phone" value="<?= htmlspecialchars($s['phone']) ?>"><br>
  Địa chỉ: <input name="address" value="<?= htmlspecialchars($s['address']) ?>"><br>
  <button type="submit">Lưu</button>
</form>
<a href="index.php">Quay lại</a>
</body></html>
