<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>PHP / sqlsrv check</title>
<style>
    body { font-family: 'Segoe UI', Tahoma, sans-serif; background:#f4f5f9; padding:30px; }
    .box { max-width:700px; margin:auto; background:#fff; border-radius:12px; padding:24px 28px; box-shadow:0 8px 24px rgba(0,0,0,.1); }
    h2 { margin-top:0; }
    table { width:100%; border-collapse:collapse; font-size:15px; }
    td { padding:10px 8px; border-bottom:1px solid #eee; }
    td:first-child { color:#555; width:45%; }
    td:last-child { font-weight:600; }
    .ok { color:#1a8a1a; }
    .no { color:#c62828; }
</style>
</head>
<body>
<div class="box">
    <h2>ผลตรวจสอบ PHP + sqlsrv</h2>
    <table>
        <tr><td>PHP Version</td><td><?= PHP_VERSION ?></td></tr>
        <tr><td>Architecture</td><td><?= PHP_INT_SIZE === 8 ? 'x64 (64-bit)' : 'x86 (32-bit)' ?></td></tr>
        <tr><td>Thread Safety</td><td><?= ZEND_THREAD_SAFE ? 'TS (Thread Safe)' : 'NTS (Non Thread Safe)' ?></td></tr>
        <tr><td>php.ini ที่ใช้จริง</td><td><?= php_ini_loaded_file() ?: '(ไม่พบ)' ?></td></tr>
        <tr><td>extension_dir</td><td><?= ini_get('extension_dir') ?></td></tr>
        <tr><td>sqlsrv โหลดแล้ว?</td>
            <td class="<?= extension_loaded('sqlsrv') ? 'ok' : 'no' ?>">
                <?= extension_loaded('sqlsrv') ? '✅ YES' : '❌ NO' ?>
            </td></tr>
        <tr><td>pdo_sqlsrv โหลดแล้ว?</td>
            <td class="<?= extension_loaded('pdo_sqlsrv') ? 'ok' : 'no' ?>">
                <?= extension_loaded('pdo_sqlsrv') ? '✅ YES' : '❌ NO' ?>
            </td></tr>
    </table>
</div>
</body>
</html>