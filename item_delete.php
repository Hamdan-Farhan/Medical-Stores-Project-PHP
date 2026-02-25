<?php
include("db.php");
require_admin(); // الحذف للمدير فقط
$id = (int)($_GET['id'] ?? 0);
$conn->query("DELETE FROM items WHERE id=$id");
header("Location: items.php");
