<?php
include(__DIR__ . '/../../../connection/conndb.php');
session_start();

/* ================= รับค่า ================= */
$memberId    = $_POST['id'] ?? null;
$firstName   = $_POST['firstName'] ?? '';
$lastName    = $_POST['lastName'] ?? '';
$deptID  = $_POST['department'] ?? '';
$title   = $_POST['title'] ?? '';

$advAllowance    = isset($_POST['advAllowance']) ? (float)$_POST['advAllowance'] : 0;
$newAdvAllowance = isset($_POST['newAdvAllowance']) ? (float)$_POST['newAdvAllowance'] : 0;

// $bodyStart = $_POST['bodyStart'] ?? null;
// $bodyEnd   = $_POST['bodyEnd'] ?? null;
$bodyIdSort = $_POST['bodyIdSort'] ?? null;

$bodyStart = null;
$bodyEnd   = null;

if ($bodyIdSort) {

    // แยกด้วย space หรือ comma
    $parts = preg_split('/[\s,]+/', trim($bodyIdSort));

    $numbers = [];

    foreach ($parts as $part) {
        if (strpos($part, '-') !== false) {
            [$start, $end] = explode('-', $part);
            if (is_numeric($start)) $numbers[] = (int)$start;
            if (is_numeric($end))   $numbers[] = (int)$end;
        } else {
            if (is_numeric($part)) $numbers[] = (int)$part;
        }
    }

    if (!empty($numbers)) {
        $min = min($numbers);
        $max = max($numbers);

        // ถ้ามีแค่ค่าเดียว
        if ($min === $max) {
            $bodyStart = $min;
            $bodyEnd   = null;
        } else {
            $bodyStart = $min;
            $bodyEnd   = $max;
        }
    }
}

$bodyPay = ($bodyEnd === null || $bodyEnd === '' || $bodyStart === $bodyEnd)
    ? $bodyStart
    : $bodyStart . '-' . $bodyEnd;

$totalBody = isset($_POST['totalBody']) ? (int)$_POST['totalBody'] : 0;

$mark   = $_POST['mark'] ?? null;
$calEnd = $_POST['calEnd'] ?? null;
$bodyIdSort = $_POST['bodyIdSort'] ?? null;

if (!$memberId) {
    die("Missing memberId");
}

/* ================= คำนวณ ================= */
$totalAdvAllowance = $advAllowance + $newAdvAllowance;
$totalPayment      = $totalBody * 20;
$remain            = $totalAdvAllowance - $totalPayment;

/* ================= TRANSACTION ================= */
sqlsrv_begin_transaction($conn);

try {

    /* ===== Check Member Profile ===== */
    $sql  = "SELECT firstName, lastName, deptID, title FROM Member WHERE id = ?";
    $stmt = sqlsrv_query($conn, $sql, [$memberId]);

    if ($stmt === false) {
        throw new Exception(print_r(sqlsrv_errors(), true));
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if ($row) {
        if (
            $row['firstName'] !== $firstName ||
            $row['lastName'] !== $lastName ||
            $row['deptID'] !== $deptID ||
            $row['title'] !== $title
        ) {
            $sql = "UPDATE Member 
                    SET firstName = ?, lastName = ?, deptID = ?, title = ?
                    WHERE id = ?";

            $stmt = sqlsrv_query($conn, $sql, [
                $firstName,
                $lastName,
                $deptID,
                $title,
                $memberId
            ]);

            if ($stmt === false) {
                throw new Exception(print_r(sqlsrv_errors(), true));
            }
        }
    }


if ((float)$newAdvAllowance == 0) {
    $credit = 0;
    $status = 'success';

    $debit = '-'.$totalPayment;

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
        $newAdvAllowance,
        $totalAdvAllowance,
        $credit,
        $debit,
        $remain,
        $status,
    ];

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        throw new Exception(print_r(sqlsrv_errors(), true));
    }

    /* ===== COMMIT ===== */
    sqlsrv_commit($conn);


    
}else if((float)$newAdvAllowance > 0){
        $credit = '+'.$newAdvAllowance;
        $debit  = 0;
        $status = 'success';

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
        $newAdvAllowance,
        $totalAdvAllowance,
        $credit,
        $debit,
        $totalAdvAllowance,
        $status,
    ];

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        throw new Exception(print_r(sqlsrv_errors(), true));
    }

    /* ===== COMMIT ===== */
    sqlsrv_commit($conn);


      $credit = 0;
        $debit  = '-'.$totalPayment;
        $status = 'success';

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
        $totalAdvAllowance,
        0,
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
}

    /* ===== UPDATE advAllowance ===== */
    $sql = "UPDATE Member SET advAllowance = ? WHERE id = ?";
    $stmt = sqlsrv_query($conn, $sql, [$remain, $memberId]);

    if ($stmt === false) {
        throw new Exception(print_r(sqlsrv_errors(), true));
    }

   

    /* ===== INSERT Payment ===== */
    $sql = "
        INSERT INTO Payment
        (memberId, newAdvAllowance, bodyPay, advAllowance, mark, calEnd,
         totalPay, totalBody, totalAdvAllowance, balance, createdAt, updatedAt)
        VALUES
        (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, GETDATE(), GETDATE())
    ";

    $params = [
        $memberId,
        $newAdvAllowance,
        $bodyPay,
        $advAllowance,
        $mark,
        $calEnd,
        $totalPayment,
        $totalBody,
        $totalAdvAllowance,
        $remain
    ];

    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt === false) {
        throw new Exception(print_r(sqlsrv_errors(), true));
    }

    /* ===== COMMIT ===== */
    sqlsrv_commit($conn);

    //BodyID
    $sqlId = "SELECT TOP 1 id FROM Payment ORDER BY id DESC";
$stmtId = sqlsrv_query($conn, $sqlId);

if ($stmtId === false) {
    throw new Exception(print_r(sqlsrv_errors(), true));
}

$row = sqlsrv_fetch_array($stmtId, SQLSRV_FETCH_ASSOC);
$paymentId = $row['id'];
    

// ===== ดึงเฉพาะ bodyId ที่มีจริงใน PassMember =====
$sqlSelect = "SELECT bodyId FROM PassMember WHERE bodyId BETWEEN ? AND ?";
$stmtSelect = sqlsrv_query($conn, $sqlSelect, [$bodyStart, $bodyEnd]);

if ($stmtSelect === false) {
    throw new Exception(print_r(sqlsrv_errors(), true));
}

/* ===== INSERT bodyPassPay ===== */
$sql = "
    INSERT INTO bodyPassPay
    (paymentID, bodyID, memberID)
    VALUES
    (?, ?, ?)
";

/* ===== INSERT bodyPassPay ===== */

// ถ้า bodyStart = bodyEnd ให้ insert ครั้งเดียว ไม่ต้องวนลูป
if ($bodyEnd === null || $bodyEnd === '') {
    $params = [
        $paymentId,
        $bodyStart, // ใช้ตัวเดียว
        $memberId
    ];

    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        sqlsrv_rollback($conn);
        throw new Exception(print_r(sqlsrv_errors(), true));
    }
} 

// ===== loop จากผลลัพธ์จริงใน DB =====
// ===== ดึงเฉพาะ bodyId ที่มีจริง =====

while ($row = sqlsrv_fetch_array($stmtSelect, SQLSRV_FETCH_ASSOC)) {
    $bodyID = $row['bodyId'];

    $params = [$paymentId, $bodyID, $memberId];

    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        sqlsrv_rollback($conn);
        throw new Exception(print_r(sqlsrv_errors(), true));
    }

    $insertCount++;
}

sqlsrv_commit($conn);


    $_SESSION['success'] = "บันทึกการชำระเงิน ID : {$paymentId} สำเร็จ";
    header("Location: ../../../../frontend/payment/payment.php");
    exit;

} catch (Exception $e) {

    sqlsrv_rollback($conn);
    die("Error: " . $e->getMessage());
}
?>