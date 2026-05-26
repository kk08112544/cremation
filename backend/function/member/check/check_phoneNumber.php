<?php
require_once __DIR__ . '/../../../connection/conndb.php';

header('Content-Type: application/json; charset=utf-8');

$telephone = trim($_GET['telephone'] ?? '');

/* ===== ไม่กรอก ===== */
if ($telephone === '') {
    echo json_encode([
        'exists'  => true,
        'message' => 'กรุณากรอกเบอร์มือถือ'
    ]);
    exit;
}

/* ===== รูปแบบเบอร์มือถือไทย 10 หลัก ===== */
if (!preg_match('/^[0-9]{9}$/', $telephone)) {
    echo json_encode([
        'exists'  => true,
        'message' => 'เบอร์ต้องเป็นตัวเลข 9 หลัก ตั้งแต่ 0-9'
    ]);
    exit;
}


/* ===== ผ่านเงื่อนไข ===== */
echo json_encode([
    'exists' => false
]);
exit;
?>