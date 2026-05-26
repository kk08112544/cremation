<?php
include(__DIR__ . '/../../../connection/conndb.php');
session_start();

// ใช้ GET หรือ POST ต้องตรงกับ JS
$id = $_GET['id'] ?? null; // หรือ $_POST['id']
if (!$id) {
    die("Missing ID");
}

sqlsrv_begin_transaction($conn);

$deletedAt = date('Y-m-d H:i:s');

/* ===== Soft delete Payment ===== */
$sql = "UPDATE Payment SET deletedAt = ? WHERE id = ?";
$stmt = sqlsrv_prepare($conn, $sql, [$deletedAt, $id]);
if (!$stmt || !sqlsrv_execute($stmt)) {
    sqlsrv_rollback($conn);
    die(print_r(sqlsrv_errors(), true));
}

$deletedAt = date('Y-m-d H:i:s');
/* ===== Soft delete bodyPassPay ===== */
$sql = "UPDATE bodyPassPay SET deletedAt = ? WHERE paymentID = ?";
$stmt = sqlsrv_prepare($conn, $sql, [$deletedAt, $id]);
if (!$stmt || !sqlsrv_execute($stmt)) {
    sqlsrv_rollback($conn);
    die(print_r(sqlsrv_errors(), true));
}






if (sqlsrv_execute($stmt)) {
    // SQL GET totalPay
$sql = "SELECT * FROM Payment WHERE id = ?";
$params = [$id];

$stmt = sqlsrv_prepare($conn, $sql, $params);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}

if (!sqlsrv_execute($stmt)) {
    die(print_r(sqlsrv_errors(), true));
}

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

$totalPay = $row['totalPay'] ?? 0;
$memberId = $row['memberId'] ?? 0;

// SQL GET advance allowance
$sql = "SELECT * FROM Member WHERE id = ?";
$params = [$memberId];

$stmt = sqlsrv_prepare($conn, $sql, $params);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}

if (!sqlsrv_execute($stmt)) {
    die(print_r(sqlsrv_errors(), true));
}

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

$advAllowance = $row['advAllowance'] ?? 0;


$totalAdvAllowance = $advAllowance + $totalPay;

//Update new Total advAllowance
$sql = "UPDATE Member SET advAllowance = ? WHERE id = ?";
$params = [$totalAdvAllowance, $memberId];


$stmt = sqlsrv_prepare($conn, $sql, $params);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}

if (!sqlsrv_execute($stmt)) {
    die(print_r(sqlsrv_errors(), true));
}

  $credit = '+'.$totalPay;
  $debit  = 0;
  $status = 'refund';
  $remain = $totalAdvAllowance;
 /* ===== INSERT TransactionRollback ===== */
    $sql = "
        INSERT INTO transactionRollBack
        (memberId, advAllowance, newAdvAllowance, totalAdvAllowance, credit, debit,remain,
         status, createdAt,updatedAt)
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?,GETDATE(), GETDATE())
    ";

    $params = [
        $memberId,
        $advAllowance,
        $totalPay,
        $totalAdvAllowance,
        $credit,
        $debit,
        $remain ,
        $status,
    ];

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        throw new Exception(print_r(sqlsrv_errors(), true));
    }

    /* ===== COMMIT ===== */
    sqlsrv_commit($conn);


    // set notify
    $_SESSION['success'] = "ลบข้อมูล ID {$id} เรียบร้อยแล้ว";

    header("Location: ../../../../frontend/payment/payment.php");
    exit();
} else {
    die(print_r(sqlsrv_errors(), true));
}
?>