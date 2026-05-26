<?php
include (__DIR__ . '/../../../connection/conndb.php');
session_start();

// ตรวจสอบการเชื่อมต่อ
if (!$conn) {
    die("Connection failed: " . print_r(sqlsrv_errors(), true));
}


$title = $_POST['title'] ?? null;
echo "Title = " . ($title ?? 'ไม่มีค่า');
// ตรวจสอบค่าที่ส่งมา
if (
    empty($_POST['title']) ||
    empty($_POST['firstName']) ||
    empty($_POST['lastName']) ||
    empty($_POST['idCard']) ||
    empty($_POST['phoneNumber']) || 
    empty($_POST['dateOfBirth']) ||
    empty($_POST['sex']) ||
    empty($_POST['govType']) ||
    empty($_POST['phoneOffice'])
) {
    echo "Content cannot be empty";
    exit;
}


// รับค่าจากฟอร์ม
$title       = $_POST['title'];
$firstName   = $_POST['firstName'];
$lastName    = $_POST['lastName'];
$idCard      = $_POST['idCard'];
$phoneNumber = $_POST['phoneNumber'];
$dateOfBirth = $_POST['dateOfBirth'];
// แปลงรูปแบบวันที่
$dateObj =DateTime::createFromFormat('d/m/Y', $dateOfBirth);
if (!$dateObj) {
    echo "Invalid date format";
    exit;
}

$passwordPlain = $dateObj->format('Ymd'); // yyyymmdd
$hashPassword  = password_hash($passwordPlain, PASSWORD_DEFAULT);

$dateOfBirth = $_POST['dateOfBirth']; // 15/08/2545

$dateObj = DateTime::createFromFormat('d/m/Y', $dateOfBirth);

if (!$dateObj) {
    die("Invalid date format");
}

// แปลง พ.ศ. -> ค.ศ.
$dateObj->modify('-543 years');

$dateOfBirthAD = $dateObj->format('Y-m-d'); 

$sex    =  $_POST['sex'];
$govType = $_POST['govType'];
$phoneOffice = $_POST['phoneOffice'];

/// ==================
/// ตรวจสอบข้อมูลซ้ำ
/// ==================
// $checkSql = "SELECT * FROM users WHERE idCard = ? OR phoneNumber = ? ";
// $checkParams = [$idCard, $phoneNumber];

// $checkStmt = sqlsrv_prepare($conn, $checkSql, $checkParams);
// sqlsrv_execute($checkStmt);

// if (sqlsrv_fetch($checkStmt)) {
//     // ถ้ามีข้อมูลอยู่แล้ว
//     echo "This Id Card or Phone Number is Already Exists";
//     exit;
// }

// sqlsrv_free_stmt($checkStmt);


/// ==================
/// INSERT ข้อมูลใหม่
/// ==================
$insertSql = "
INSERT INTO users (title,firstName, lastName, idCard, password, phoneNumber, dateOfBirth,sex, govType, phoneOffice)
VALUES (?,?, ?, ?, ?, ?, ?, ? , ? , ?);
SELECT SCOPE_IDENTITY() AS insert_id;
";

$params = [$title, $firstName, $lastName, $idCard, $hashPassword, $phoneNumber,$dateOfBirthAD, $sex, $govType, $phoneOffice];

$stmt = sqlsrv_prepare($conn, $insertSql, $params);

if ($stmt === false) {
    die("SQL Prepare Error: " . print_r(sqlsrv_errors(), true));
}

if (!sqlsrv_execute($stmt)) {
    die("SQL Execute Error: " . print_r(sqlsrv_errors(), true));
}

/* 👉 ข้าม result set แรก (INSERT) */
sqlsrv_next_result($stmt);

/* 👉 ดึง insert_id */
$lastId = null;
if (sqlsrv_fetch($stmt)) {
    $lastId = sqlsrv_get_field($stmt, 0);
}

$_SESSION['success'] = "สมัครแอดมิน ID {$lastId} เรียบร้อยแล้ว";
header("Location: ../../../../frontend/user/user.php");
exit();


sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);
?>
