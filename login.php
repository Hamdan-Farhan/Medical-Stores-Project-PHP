<?php

include("db.php");
$err = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = trim($_POST['username'] ?? "");
  $password = $_POST['password'] ?? "";

  $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username=? LIMIT 1");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($row = $res->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['username'] = $row['username'];
      $_SESSION['role'] = $row['role'];
      $conn->query("UPDATE users SET is_online=1, last_login=NOW() WHERE id={$row['id']}");
      header("Location: index.php");
      exit;
    }
  }
  $err = "❌ اسم المستخدم أو كلمة المرور غير صحيحة";
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل الدخول</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
  <div class="login-card">
    <h2>تسجيل الدخول</h2>
    <?php if($err): ?><div class="alert-danger"><?= $err ?></div><?php endif; ?>
    <form method="post">
      <input type="text" name="username" placeholder="اسم المستخدم" required>
      <input type="password" name="password" placeholder="كلمة المرور" required>
      <button type="submit">دخول</button>
    </form>
  </div>
</body>
</html>
