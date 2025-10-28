<?php
require_once __DIR__ . '/../backend/db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $stmt=$pdo->prepare("INSERT INTO students(fullname,email,phone,address) VALUES(?,?,?,?)");
  $stmt->execute([$_POST['fullname'],$_POST['email'],$_POST['phone'],$_POST['address']]);
  header("Location: index.php");
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Thêm sinh viên</title></head><body>
<h1>Thêm sinh viên</h1>
<form method="post">
  Họ tên: <input name="fullname"><br>
  Email: <input name="email"><br>
  Điện thoại: <input name="phone"><br>
  Địa chỉ: <input name="address"><br>
  <button type="submit">Lưu</button>
</form>
<a href="index.php">Quay lại</a>
</body></html>
