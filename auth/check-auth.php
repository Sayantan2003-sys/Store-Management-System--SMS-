<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
header("Location: /STORE_MS/auth/login.php");
exit;
}
?>