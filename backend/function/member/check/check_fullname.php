<?php
include(__DIR__ . '/../../../connection/conndb.php');
header('Content-Type: application/json');

$firstName = trim($_GET['firstName'] ?? '');
$lastName  = trim($_GET['lastName'] ?? '');
$title     = trim($_GET['title'] ?? '');

if ($firstName === '' || $lastName === '') {
    echo json_encode([
        'success' => false,
        'message' => 'กรอกชื่อและนามสกุล'
    ]);
    exit;
}

if ($firstName === 'แอดมินหลัก' || $lastName === 'แอดมินหลัก' || $title === 'แอดมินหลัก') {
    echo json_encode([
        'success' => true,
        'valid'   => false,
        'message' => 'ไม่สามารถใช้ ชื่อ นามสกุล คำนำหน้า ว่า แอดมินหลักได้'
    ]);
    exit; // ⭐ สำคัญมาก
}

$sqlCheck = "SELECT COUNT(*) AS total FROM users WHERE firstName = ? AND lastName = ?";
$stmtCheck = sqlsrv_query($conn, $sqlCheck, [$firstName,$lastName]);

$rowCheck = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC);
$isDuplicate = ((int)$rowCheck['total'] > 0);

echo json_encode([
    'success' => true,
    'exists'  => $isDuplicate,
    'message' => $isDuplicate ? 'ชื่อและนามสกุลซ้ำกับสมาชิกเดิม' : ''
]);
exit;
?>