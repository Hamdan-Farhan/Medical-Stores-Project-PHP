<?php
include("db.php");
require_admin();

$id = (int)($_GET['id'] ?? 0);
$u = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
if(!$u){ die("المستخدم غير موجود"); }

if($_SERVER['REQUEST_METHOD']==='POST'){

  $username = trim($_POST['username']);
  $role = ($_POST['role']==='admin') ? 'admin' : 'user';
  $pass_sql = "";

  if(!empty($_POST['password'])){
    $hash = $conn->real_escape_string(password_hash($_POST['password'], PASSWORD_BCRYPT));
    $pass_sql = ", password='$hash'";
  }
  $sql = "UPDATE users SET username='".$conn->real_escape_string($username)."', role='$role' $pass_sql WHERE id=$id";
  if($conn->query($sql)){ header("Location: users.php"); exit; }
  else { $err = "خطأ: ".$conn->error; }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head><meta charset="UTF-8"><title>تعديل مستخدم</title><link rel="stylesheet" href="style.css"></head>
<body>
  <aside class="sidebar"><div class="brand">المخازن الطبية</div></aside>
  <main class="main narrow">
    <header class="topbar"><div class="title">تعديل مستخدم</div></header>
    <?php if(!empty($err)): ?><div class="alert-danger"><?= $err ?></div><?php endif; ?>
    <form class="form" method="post">
      <label>اسم المستخدم</label>
      <input type="text" name="username" value="<?= htmlspecialchars($u['username']) ?>" required>
      <label>كلمة المرور (اتركها فارغة بدون تغيير)</label>
      <input type="password" name="password">
      <label>الدور</label>
      <select name="role">
        <option value="user" <?= $u['role']=='user'?'selected':'' ?>>User</option>
        <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
      </select>
      <button class="btn" type="submit"><i class="fa fa-save"></i> حفظ</button>
      <a class="btn light" href="users.php">رجوع</a>
    </form>
  </main>
</body>
</html>
