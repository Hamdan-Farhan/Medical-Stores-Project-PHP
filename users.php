<?php
include("db.php");
require_admin();

$u = $conn->query("SELECT id, username, role, is_online, last_login, created_at FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8"><title>المستخدمون</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <aside class="sidebar">
    <div class="brand"><i class="fa fa-hospital"></i> المخازن الطبية</div>
    <ul>
      <li><a href="index.php"><i class="fa fa-gauge"></i> لوحة التحكم</a></li>
      <li><a href="items.php"><i class="fa fa-pills"></i> إدارة الأصناف</a></li>
      <li><a href="notifications.php"><i class="fa fa-bell"></i> الإشعارات</a></li>
      <li class="active"><a href="users.php"><i class="fa fa-users"></i> المستخدمون</a></li>
      <li><a href="logout.php"><i class="fa fa-right-from-bracket"></i> خروج</a></li>
    </ul>
  </aside>

  <main class="main">
    <header class="topbar">
      <div class="title">إدارة المستخدمين</div>
      <a class="btn" href="user_add.php"><i class="fa fa-user-plus"></i> إضافة مستخدم</a>
    </header>

    <div class="card">
      <table class="table">
        <thead><tr><th>#</th><th>المستخدم</th><th>الدور</th><th>الحالة</th><th>آخر دخول</th><th>الإجراءات</th></tr></thead>
        <tbody>
          <?php while($r=$u->fetch_assoc()): ?>
          <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['username']) ?></td>
            <td><span class="tag <?= $r['role']=='admin'?'tag-admin':'tag-user' ?>"><?= $r['role'] ?></span></td>
            <td><?= $r['is_online'] ? '🟢 متصل' : '🔴 غير متصل' ?></td>
            <td><?= htmlspecialchars($r['last_login'] ?: '—') ?></td>
            <td class="actions">
              <a class="icon edit" href="user_edit.php?id=<?= $r['id'] ?>"><i class="fa fa-pen"></i></a>
              <a class="icon delete" href="user_delete.php?id=<?= $r['id'] ?>" onclick="return confirm('حذف المستخدم؟');"><i class="fa fa-trash"></i></a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
