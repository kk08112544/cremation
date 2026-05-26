<?php
include(__DIR__ . '/../../../connection/conndb.php');
header('Content-Type: application/json');

$firstName = trim($_GET['firstName'] ?? '');
$lastName = trim($_GET['lastName'] ?? '');
$title   = trim($_GET['title'] ?? '');

if ($firstName === '') {
    echo json_encode([
        'success' => false,
        'error' => 'Missing Firstname'
    ]);
    exit;
}

if ($lastName === '') {
    echo json_encode([
        'success' => false,
        'error' => 'Missing Lastname'
    ]);
    exit;
}

// if($firstName === 'แอดมินหลัก' || $lastName === 'แอดมินหลัก' || $title === 'แอดมินหลัก'){
//     echo json_encode([
//     'success' => true,
//     'valid'  => false,   // ⭐ สำคัญ
//     'message' => 'ไม่สามารถใช้ ชื่อ นามสกุล คำนำหน้า ว่า แอดมินหลักได้'
// ]);
// }

// เช็คว่าซ้ำหรือไม่
$sqlCheck = "SELECT COUNT(*) AS total FROM users WHERE firstName = ? AND lastName = ?";
$stmtCheck = sqlsrv_query($conn, $sqlCheck, [$firstName,$lastName]);

if ($stmtCheck === false) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error'
    ]);
    exit;
}

$rowCheck = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC);
$isDuplicate = ((int)$rowCheck['total'] > 0);

// ส่งผลลัพธ์กลับไป frontend
echo json_encode([
    'success' => true,
    'exists'  => $isDuplicate,   // ⭐ สำคัญ
    'message' => $isDuplicate ? 'ชื่อและนามสกุลซ้ำกับสมาชิกเดิมโปรดตรวจสอบให้แน่ใจว่าเลขบัตรประชาชนและเบอร์มือถือว่าซ้ำกันไหม' : ''
]);



exit;
?>