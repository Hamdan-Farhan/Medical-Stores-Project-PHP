<?php
include("db.php");
require_admin();

if($_SERVER['REQUEST_METHOD']==='POST'){
  $username = trim($_POST['username']);
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
  $role = ($_POST['role']==='admin') ? 'admin' : 'user';

  $stmt = $conn->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
  $stmt->bind_param("sss",$username,$password,$role);
  if($stmt->execute()){ header("Location: users.php"); exit; }
  else { $err="خطأ: ".$conn->error; }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head><meta charset="UTF-8"><title>إضافة مستخدم</title><link rel="stylesheet" href="style.css"></head>
<body>
  <aside class="sidebar"><div class="brand">المخازن الطبية</div></aside>
  <main class="main narrow">
    <header class="topbar"><div class="title">إضافة مستخدم</div></header>
    <?php if(!empty($err)): ?><div class="alert-danger"><?= $err ?></div><?php endif; ?>
    <form class="form" method="post">
      <label>اسم المستخدم</label>
      <input type="text" name="username" required>
      <label>كلمة المرور</label>
      <input type="password" name="password" required>
      <label>الدور</label>
      <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
      <button class="btn" type="submit"><i class="fa fa-save"></i> حفظ</button>
      <a class="btn light" href="users.php">رجوع</a>
    </form>
  </main>
</body>
</html>
