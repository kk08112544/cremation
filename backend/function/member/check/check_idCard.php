<?php
require_once __DIR__ . '/../../../connection/conndb.php';

header('Content-Type: application/json');

$idCard = trim($_GET['idCard'] ?? '');

if ($idCard === '') {
    echo json_encode([
        'exists' => true,
        'message' => 'กรุณากรอกเลขบัตรประชาชน'
    ]);
    exit;
}

// 🔐 ตรวจสูตรบัตรประชาชน
function isValidThaiID($idCard)
{
    if (!preg_match('/^[0-9]{13}$/', $idCard)) {
        return false;
    }

    $sum = 0;
    for ($i = 0; $i < 12; $i++) {
        $sum += intval($idCard[$i]) * (13 - $i);
    }

    $mod = $sum % 11;
    $checkDigit = 11 - $mod;

    if ($checkDigit >= 10) {
        $checkDigit = 0;
    }

    return intval($idCard[12]) === $checkDigit;
}

// ❌ สูตรไม่ผ่าน
if (!isValidThaiID($idCard)) {
    echo json_encode([
        'exists' => true,
        'message' => 'เลขบัตรประชาชนไม่ถูกต้องตามสูตร'
    ]);
    exit;
}

// 🔍 เช็คซ้ำในฐานข้อมูล
$sql = "SELECT id FROM Member WHERE idCard = ?  AND (deletedAt IS NULL AND status= 'ปกติ')";
$stmt = sqlsrv_query($conn, $sql, [$idCard]);

if ($stmt && sqlsrv_has_rows($stmt)) {
    echo json_encode([
        'exists' => true,
        'message' => 'เลขบัตรประชาชนนี้ถูกใช้งานแล้ว'
    ]);
} else {
    echo json_encode([
        'exists' => false
    ]);
}
