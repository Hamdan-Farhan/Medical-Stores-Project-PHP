<?php
include("db.php");
require_login();

// إحصائيات
$items_count      = $conn->query("SELECT COUNT(*) c FROM items")->fetch_assoc()['c'];
$suppliers_count  = $conn->query("SELECT COUNT(*) c FROM suppliers")->fetch_assoc()['c'];
$users_count      = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
$users_online     = $conn->query("SELECT COUNT(*) c FROM users WHERE is_online=1")->fetch_assoc()['c'];
// آخر 5 أصناف
$last_items = $conn->query("SELECT i.*, s.name supplier_name FROM items i LEFT JOIN suppliers s ON s.id=i.supplier_id ORDER BY i.id DESC LIMIT 5");
// قريبة الانتهاء خلال 30 يوم
$exp_items = $conn->query("SELECT name, quantity, expiry_date FROM items WHERE expiry_date<=DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY expiry_date ASC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة التحكم - إدارة المخازن الطبية</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <aside class="sidebar">
    <div class="brand"><i class="fa fa-hospital"></i> المخازن الطبية</div>
    <ul>
      <li class="active"><a href="index.php"><i class="fa fa-gauge"></i> لوحة التحكم</a></li>
      <li><a href="items.php"><i class="fa fa-pills"></i> إدارة الأصناف</a></li>
      <li><a href="notifications.php"><i class="fa fa-bell"></i> الإشعارات</a></li>
      <?php if(($_SESSION['role']??'user')==='admin'){ ?>
      <li><a href="users.php"><i class="fa fa-users"></i> المستخدمون</a></li>
      <?php } ?>
      <li><a href="auth/logout.php"><i class="fa fa-right-from-bracket"></i> خروج</a></li>
    </ul>
  </aside>

  <main class="main">
    <header class="topbar">
      <div class="title">مرحبًا، <?= htmlspecialchars($_SESSION['username']) ?></div>
      <div class="top-actions">
        <span class="badge"><i class="fa fa-circle"></i> متصلون: <?= $users_online ?></span>
        <a class="btn small" href="notifications.php"><i class="fa fa-bell"></i> إشعارات</a>
      </div>
    </header>

    <section class="stats-grid">
      <div class="stat blue">
        <i class="fa fa-boxes-stacked"></i>
        <div><h3><?= $items_count ?></h3><p>الأصناف</p></div>
      </div>
      <div class="stat green">
        <i class="fa fa-truck-field"></i>
        <div><h3><?= $suppliers_count ?></h3><p>الموردون</p></div>
      </div>
      <div class="stat purple">
        <i class="fa fa-users"></i>
        <div><h3><?= $users_count ?></h3><p>المستخدمون</p></div>
      </div>
      <div class="stat orange">
        <i class="fa fa-signal"></i>
        <div><h3><?= $users_online ?></h3><p>متصل الآن</p></div>
      </div>
    </section>

    <section class="grid-2">
      <div class="card">
        <div class="card-header"><i class="fa fa-hourglass-half"></i> أصناف قريبة الانتهاء (30 يوم)</div>
        <table class="table">
          <thead><tr><th>الصنف</th><th>الكمية</th><th>انتهاء</th></tr></thead>
          <tbody>
            <?php if($exp_items->num_rows): while($r=$exp_items->fetch_assoc()): ?>
              <tr class="<?= (strtotime($r['expiry_date'])<time())?'danger':'warning' ?>">
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><?= (int)$r['quantity'] ?></td>
                <td><?= htmlspecialchars($r['expiry_date']) ?></td>
              </tr>
            <?php endwhile; else: ?>
              <tr><td colspan="3">لا يوجد حاليًا ✅</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="card">
        <div class="card-header"><i class="fa fa-clock-rotate-left"></i> أحدث الأصناف</div>
        <table class="table">
          <thead><tr><th>#</th><th>الاسم</th><th>المورد</th><th>الكمية</th></tr></thead>
          <tbody>
            <?php $i=1; while($it=$last_items->fetch_assoc()): ?>
              <tr>
                <td><?= $i++ ?></td>
                <td><?= htmlspecialchars($it['name']) ?></td>
                <td><?= htmlspecialchars($it['supplier_name']??'—') ?></td>
                <td><?= (int)$it['quantity'] ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
        <div class="card-footer">
          <a class="btn" href="items.php"><i class="fa fa-list"></i> عرض كل الأصناف</a>
        </div>
      </div>
    </section>
  </main>
</body>
</html>
