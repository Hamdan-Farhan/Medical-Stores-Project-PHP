<?php
include("db.php");
if (!empty($_SESSION['user_id'])) {
  $uid = (int)$_SESSION['user_id'];
  $conn->query("UPDATE users SET is_online=0 WHERE id=$uid");
}
session_destroy();
header("Location: login.php");
