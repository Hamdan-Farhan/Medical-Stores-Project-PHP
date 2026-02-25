<?php
include("db.php");
require_admin();
$id = (int)($_GET['id'] ?? 0);
if($id === (int)($_SESSION['user_id'] ?? 0)){ die("لا يمكنك حذف نفسك."); }
$conn->query("DELETE FROM users WHERE id=$id");
header("Location: users.php");
