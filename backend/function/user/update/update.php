
<?php
include(__DIR__ . '/../../../connection/conndb.php');
session_start();

// ================= รับค่า ID =================
$id = $_POST['id'] ?? null;
if (!$id) {
    die("Missing ID");
}

$dateOfBirth = $_POST['dateOfBirth'] ?? null;


$dateOfBirth = normalizeDate($dateOfBirth);


function normalizeDate($date) {
    if (!$date) return null;

    // ลอง Y-m-d ก่อน
    $dt = DateTime::createFromFormat('Y-m-d', $date);

    // ถ้าไม่ใช่ ลอง d/m/Y
    if (!$dt) {
        $dt = DateTime::createFromFormat('d/m/Y', $date);
    }

    if (!$dt) return null;

    $year = (int)$dt->format('Y');
    if ($year > 2400) {
        $dt->setDate(
            $year - 543,
            (int)$dt->format('m'),
            (int)$dt->format('d')
        );
    }

    return $dt->format('Y-m-d');
}



// ================= รับค่าจากฟอร์ม Member =================
$data = [ 
    'title'        => $_POST['title'] ?? null,
    'firstName'    => $_POST['firstName'] ?? null,
    'lastName'     => $_POST['lastName'] ?? null,
    'idCard'       => $_POST['idCard'] ?? null,
    'phoneNumber'    => $_POST['phoneNumber'] ?? null,
    'sex'          => $_POST['sex'] ?? null,
    'govType'      => $_POST['govType'] ?? null,
    'dateOfBirth'  => $dateOfBirth,
    'phoneOffice'    => $_POST['phoneOffice'] ?? null,

];



// ================= ตรวจ duplicate =================
$checkSql = "
    SELECT id FROM  users
    WHERE (idCard = ? OR phoneNumber = ?)
    AND id <> ?
    AND deletedAt IS NULL
";
$checkStmt = sqlsrv_query($conn, $checkSql, [
    $_POST['idCard'],
    $_POST['telephone'],
    $id
]);

if ($checkStmt && sqlsrv_fetch($checkStmt)) {
    die("ID Card หรือ Telephone ซ้ำ");
}

// ================= Update Member =================
$set = [];
$params = [];

foreach ($data as $col => $val) {
    if ($val !== null && $val !== '') {
        $set[] = "$col = ?";
        $params[] = $val;
    }
}

if (!$set) {
    die("No data to update");
}

$params[] = $id;
$sql = "UPDATE users SET " . implode(", ", $set) . " WHERE id = ?";

$stmt = sqlsrv_prepare($conn, $sql, $params);
if (!$stmt || !sqlsrv_execute($stmt)) {
    die(print_r(sqlsrv_errors(), true));
}







// ================= Redirect =================
$_SESSION['success'] = "แก้ไขข้อมูล ID: $id สำเร็จ";
header("Location: ../../../../frontend/user/user.php");
exit;
?>