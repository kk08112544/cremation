<?php
include(__DIR__ . '/../../../connection/conndb.php');
session_start();

// ใช้ GET หรือ POST ต้องตรงกับ JS
$id = $_GET['id'] ?? null; // หรือ $_POST['id']
if (!$id) {
    die("Missing ID");
}

// // ==================== Fetch Member + Giver ====================
// $sql = "
// SELECT
//    *
// FROM Member 
// WHERE id = ?
// ";

// $stmt = sqlsrv_query($conn, $sql, [$id]);
// if ($stmt === false) {
//     die(print_r(sqlsrv_errors(), true));
// }

// $member = null;

// while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
//     if (!$member) {
//         $member = $row;
//     }
// }

// $bodyId = $member['bodyId'];

// /* ================= COUNT TOTAL ROW ================= */
// $countSql = "
// SELECT COUNT(*) AS total
// FROM PassMember p
// LEFT JOIN bodyPassPay b
//     ON p.bodyId = b.bodyID
//        AND b.memberID = ?
//        AND b.deletedAt IS NULL
// INNER JOIN Member m
//     ON m.id = p.memberIdDeath
// WHERE b.bodyID IS NULL       
//   AND p.bodyId >= ? 
// ";

// $params = [$id, $bodyId];
// $countStmt = sqlsrv_query($conn, $countSql, $params);

// if ($countStmt === false) {
//     die(print_r(sqlsrv_errors(), true));
// }

// $countRow = sqlsrv_fetch_array($countStmt, SQLSRV_FETCH_ASSOC);
// $total = (int)$countRow['total'];

// /* ================= CHECK COUNT ================= */
// if ($total > 0) {
//     $_SESSION['error'] = "ไม่สามารถลบข้อมูลของ ID: {$id} ได้ เนื่องจากมีข้อมูลที่เกี่ยวข้องอยู่ ($total รายการ)";
//     header("Location: ../../../../frontend/member/member.php");
//     exit();
// }
// echo "Deleting ID: $id";

// เวลา ณ ปัจจุบัน
$deletedAt = date('Y-m-d H:i:s');

// SQL soft delete
$sql = "UPDATE Member SET deletedAt = ? ,status='ลบทิ้ง' WHERE id = ?";
$params = [$deletedAt, $id];


$stmt = sqlsrv_prepare($conn, $sql, $params);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true));
}

if (sqlsrv_execute($stmt)) {
    // set notify
    $_SESSION['success'] = "ลบข้อมูล ID {$id} เรียบร้อยแล้ว";

    header("Location: ../../../../frontend/member/member.php");
    exit();
} else {
    die(print_r(sqlsrv_errors(), true));
}
?>