<?php
// admin/includes/auth.php
if(session_status() === PHP_SESSION_NONE) session_start();
require_once '../includes/db.php';
$db = getDB();
$admin_timeout = 10 * 60;
if(isset($_SESSION['admin_logged_in'], $_SESSION['admin_id'], $_SESSION['admin_username'])){
    if(isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $admin_timeout){
        $uid = (int)$_SESSION['admin_id'];
        $uname = $db->real_escape_string($_SESSION['admin_username']);
        $ip = $db->real_escape_string($_SERVER['REMOTE_ADDR'] ?? '');
        $db->query("INSERT INTO admin_activity_log (admin_id,admin_username,action,details,ip_address) VALUES ($uid,'$uname','timeout','Session expired after 10 minutes of inactivity','$ip')");
        session_unset();
        session_destroy();
        header('Location: login.php?msg=timeout'); exit;
    }
    $_SESSION['last_activity'] = time();
}
if(!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php'); exit;
}
