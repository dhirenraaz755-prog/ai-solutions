<?php
session_start();
require_once '../includes/db.php';
$db = getDB();

// Log the logout
if(isset($_SESSION['admin_id'], $_SESSION['admin_username'])){
  $uid = (int)$_SESSION['admin_id'];
  $uname = $db->real_escape_string($_SESSION['admin_username']);
  $ip = $db->real_escape_string($_SERVER['REMOTE_ADDR']??'');
  $db->query("INSERT INTO admin_activity_log (admin_id,admin_username,action,details,ip_address) VALUES ($uid,'$uname','logout','Admin logged out','$ip')");
}

session_destroy();
header('Location: login.php?msg=logout_success');
exit;
