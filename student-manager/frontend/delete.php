<?php
require_once __DIR__ . '/../backend/db.php';
$id=$_GET['id']??0;
$stmt=$pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$s=$stmt->fetch();
if(!$s) die("Không tìm thấy");
if($_SERVER['REQUEST_METHOD']==='POST'){
  if($_POST['confirm']==='yes'){
    $stmt=$pdo->prepare("DELETE FROM students WHERE id=?");
    $stmt->execute([$id]);
  }
  header("Location: index.php");
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Xóa sinh viên</title></head><body>
<h1>Xóa sinh viên</h1>
<p>Bạn có chắc chắn muốn xóa <?= htmlspecialchars($s['fullname']) ?>?</p>
<form method="post">
  <button name="confirm" value="yes">Có</button>
  <button name="confirm" value="no">Không</button>
</form>
</body></html>
