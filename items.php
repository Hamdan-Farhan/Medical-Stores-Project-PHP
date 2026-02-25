
<?php
include("db.php");
require_login();

$q = $conn->query("SELECT i.*, s.name AS supplier FROM items i LEFT JOIN suppliers s ON s.id=i.supplier_id ORDER BY i.id DESC");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إدارة الأصناف</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <aside class="sidebar">
    <div class="brand"><i class="fa fa-hospital"></i> المخازن الطبية</div>
    <ul>
      <li><a href="index.php"><i class="fa fa-gauge"></i> لوحة التحكم</a></li>
      <li class="active"><a href="items.php"><i class="fa fa-pills"></i> إدارة الأصناف</a></li>
      <li><a href="notifications.php"><i class="fa fa-bell"></i> الإشعارات</a></li>
      <?php if(($_SESSION['role']??'user')==='admin'){ ?><li><a href="users.php"><i class="fa fa-users"></i> المستخدمون</a></li><?php } ?>
      <li><a href="logout.php"><i class="fa fa-right-from-bracket"></i> خروج</a></li>
    </ul>
  </aside>

  <main class="main">
    <header class="topbar">
      <div class="title"><i class="fa fa-pills"></i> إدارة الأصناف</div>
      <a class="btn" href="item_add.php"><i class="fa fa-plus"></i> إضافة صنف</a>
    </header>

    <div class="card">
      <table class="table">
        <thead>
          <tr>
            <th>#</th><th>الاسم</th><th>المورد</th><th>الكمية</th><th>الإنتاج</th><th>الانتهاء</th><th>الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; while($r=$q->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= htmlspecialchars($r['supplier'] ?? '—') ?></td>
            <td><?= (int)$r['quantity'] ?></td>
            <td><?= htmlspecialchars($r['production_date']) ?></td>
            <td><?= htmlspecialchars($r['expiry_date']) ?></td>
            <td class="actions">
              <a class="icon edit" href="item_edit.php?id=<?= $r['id'] ?>" title="تعديل"><i class="fa fa-pen"></i></a>
              <?php if(($_SESSION['role']??'user')==='admin'){ ?>
              <a class="icon delete" href="item_delete.php?id=<?= $r['id'] ?>" onclick="return confirm('حذف الصنف؟');" title="حذف"><i class="fa fa-trash"></i></a>
              <?php } ?>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
