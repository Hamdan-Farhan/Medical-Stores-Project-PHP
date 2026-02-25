<?php
include("db.php");
require_login();

$exp_items = $conn->query("SELECT name, quantity, expiry_date FROM items WHERE expiry_date<=DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY expiry_date ASC");
$low_stock = $conn->query("SELECT name, quantity FROM items WHERE quantity<=10 ORDER BY quantity ASC");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>الإشعارات</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <aside class="sidebar">
    <div class="brand"><i class="fa fa-hospital"></i> المخازن الطبية</div>
    <ul>
      <li><a href="index.php"><i class="fa fa-gauge"></i> لوحة التحكم</a></li>
      <li><a href="items.php"><i class="fa fa-pills"></i> إدارة الأصناف</a></li>
      <li class="active"><a href="notifications.php"><i class="fa fa-bell"></i> الإشعارات</a></li>
      <?php if(($_SESSION['role']??'user')==='admin'){ ?><li><a href="users.php"><i class="fa fa-users"></i> المستخدمون</a></li><?php } ?>
      <li><a href="logout.php"><i class="fa fa-right-from-bracket"></i> خروج</a></li>
    </ul>
  </aside>

  <main class="main">
    <header class="topbar"><div class="title"><i class="fa fa-bell"></i> الإشعارات</div></header>

    <div class="card">
      <div class="card-header">⏳ أصناف قريبة الانتهاء</div>
      <ul class="notif">
        <?php if($exp_items->num_rows): while($r=$exp_items->fetch_assoc()): ?>
          <li class="warning"><i class="fa fa-clock"></i> <?= htmlspecialchars($r['name']) ?> — ينتهي: <b><?= $r['expiry_date'] ?></b> — كمية: <b><?= (int)$r['quantity'] ?></b></li>
        <?php endwhile; else: ?>
          <li>لا يوجد تنبيهات انتهاء ✅</li>
        <?php endif; ?>
      </ul>
    </div>

    <div class="card">
      <div class="card-header">📦 مخزون منخفض (≤10)</div>
      <ul class="notif">
        <?php if($low_stock->num_rows): while($r=$low_stock->fetch_assoc()): ?>
          <li class="danger"><i class="fa fa-triangle-exclamation"></i> <?= htmlspecialchars($r['name']) ?> — كمية: <b><?= (int)$r['quantity'] ?></b></li>
        <?php endwhile; else: ?>
          <li>لا يوجد نقص بالمخزون ✅</li>
        <?php endif; ?>
      </ul>
    </div>
  </main>
</body>
</html>
