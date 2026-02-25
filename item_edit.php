<?php
include("db.php");
require_login();
$id = (int)($_GET['id'] ?? 0);
$it = $conn->query("SELECT * FROM items WHERE id=$id")->fetch_assoc();
if(!$it){ die("الصنف غير موجود"); }
$sup = $conn->query("SELECT id,name FROM suppliers ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name']);
  $quantity = (int)$_POST['quantity'];
  $price = (float)$_POST['price'];
  $supplier_id = ($_POST['supplier_id']!=="") ? (int)$_POST['supplier_id'] : NULL;
  $production_date = $_POST['production_date'] ?: NULL;
  $expiry_date = $_POST['expiry_date'] ?: NULL;

  $sql = "UPDATE items SET
          name='".$conn->real_escape_string($name)."',
          quantity=$quantity,
          price=$price,
          supplier_id=".($supplier_id?:'NULL').",
          production_date=".($production_date?"'".$conn->real_escape_string($production_date)."'":"NULL").",
          expiry_date=".($expiry_date?"'".$conn->real_escape_string($expiry_date)."'":"NULL")."
          WHERE id=$id";
  if ($conn->query($sql)) { header("Location: items.php"); exit; }
  else { $err = "خطأ: ".$conn->error; }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8"><title>تعديل صنف</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
  <aside class="sidebar"><div class="brand">المخازن الطبية</div></aside>
  <main class="main narrow">
    <header class="topbar"><div class="title">تعديل صنف</div></header>
    <?php if(!empty($err)): ?><div class="alert-danger"><?= $err ?></div><?php endif; ?>
    <form class="form" method="post">
      <label>اسم الصنف</label>
      <input type="text" name="name" value="<?= htmlspecialchars($it['name']) ?>" required>

      <label>الكمية</label>
      <input type="number" name="quantity" value="<?= (int)$it['quantity'] ?>" required>

      <label>السعر</label>
      <input type="number" step="0.01" name="price" value="<?= (float)$it['price'] ?>" required>

      <label>المورد</label>
      <select name="supplier_id">
        <option value="">— بدون —</option>
        <?php while($s=$sup->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>" <?= ($it['supplier_id']==$s['id'])?'selected':'' ?>><?= htmlspecialchars($s['name']) ?></option>
        <?php endwhile; ?>
      </select>

      <div class="grid-2">
        <div>
          <label>تاريخ الإنتاج</label>
          <input type="date" name="production_date" value="<?= htmlspecialchars($it['production_date']) ?>">
        </div>
        <div>
          <label>تاريخ الانتهاء</label>
          <input type="date" name="expiry_date" value="<?= htmlspecialchars($it['expiry_date']) ?>">
        </div>
      </div>

      <button class="btn" type="submit"><i class="fa fa-save"></i> حفظ</button>
      <a class="btn light" href="items.php">رجوع</a>
    </form>
  </main>
</body>
</html>
