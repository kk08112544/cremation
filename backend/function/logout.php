<?php
session_start();

$_SESSION['logout'] = 'ออกจากระบบสำเร็จ';

header("Location: ../../frontend/auth/login.php");
exit;
?>