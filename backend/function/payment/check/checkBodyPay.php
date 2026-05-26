<?php
include(__DIR__ . '/../../../connection/conndb.php');
header('Content-Type: application/json; charset=utf-8');

$memberId  = $_GET['id'] ?? '';
$bodyStart = $_GET['bodyStart'] ?? '';
$bodyEnd   = $_GET['bodyEnd'] ?? '';

if ($bodyStart === '') {
    echo json_encode([
        'success' => false,
        'message' => 'ศพแรกจำเป็นต้องกรอก'
    ]);
    exit;
}

/* ===== normalize ===== */
$bodyStart = (int)$bodyStart;
if ($bodyEnd === '' || $bodyEnd === null) {
    $bodyEnd = $bodyStart;
} else {
    $bodyEnd = (int)$bodyEnd;
}

if ($bodyStart > $bodyEnd) {
    echo json_encode([
        'success' => false,
        'message' => 'ศพแรกต้องน้อยกว่าศพสุดท้าย'
    ]);
    exit;
}

$inputBodyPay = ($bodyStart === $bodyEnd)
    ? $bodyStart
    : $bodyStart . '-' . $bodyEnd;

/* ===== หา bodyId ของสมาชิก ===== */
$sqlMember = "SELECT bodyId FROM Member WHERE id = ?";
$stmtMember = sqlsrv_query($conn, $sqlMember, [$memberId]);
$memberRow = sqlsrv_fetch_array($stmtMember, SQLSRV_FETCH_ASSOC);
$bodyId = (int)$memberRow['bodyId'];

/* ===== ดึง bodyId ที่ค้างทั้งหมด ===== */
$sql = "
SELECT p.bodyId
FROM PassMember p
LEFT JOIN bodyPassPay b
    ON p.bodyId = b.bodyID
   AND b.memberId = ?
   AND b.deletedAt IS NULL
WHERE b.bodyID IS NULL
  AND p.bodyId >= ?
ORDER BY p.bodyId ASC
";

$stmt = sqlsrv_query($conn, $sql, [$memberId, $bodyId]);

$bodyIds = [];
while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $bodyIds[] = (int)$r['bodyId'];
}

/* ===== จัดช่วง ===== */
function formatBodyRanges($nums) {
    if (empty($nums)) return '';

    sort($nums);

    $ranges = [];
    $start = $nums[0];
    $prev  = $nums[0];

    for ($i = 1; $i < count($nums); $i++) {
        if ($nums[$i] == $prev + 1) {
            $prev = $nums[$i];
        } else {
            $ranges[] = [$start, $prev];
            $start = $nums[$i];
            $prev  = $nums[$i];
        }
    }
    $ranges[] = [$start, $prev];

    $result = [];
    foreach ($ranges as [$s, $e]) {
        if ($s == $e) {
            $result[] = (string)$s;
        } else {
            $result[] = "$s-$e";
        }
    }

    return implode(', ', $result);
}

$text = formatBodyRanges($bodyIds);

/* ===== check duplicate ===== */
$sqlCheck = "
SELECT bodyPay
FROM Payment
WHERE memberId = ?
AND
    (CASE 
        WHEN CHARINDEX('-', bodyPay) > 0
        THEN CAST(LEFT(bodyPay, CHARINDEX('-', bodyPay) - 1) AS INT)
        ELSE CAST(bodyPay AS INT)
    END) <= ?
AND
    (CASE 
        WHEN CHARINDEX('-', bodyPay) > 0
        THEN CAST(SUBSTRING(bodyPay, CHARINDEX('-', bodyPay) + 1, LEN(bodyPay)) AS INT)
        ELSE CAST(bodyPay AS INT)
    END) >= ?
AND deletedAt IS NULL
";

$stmtCheck = sqlsrv_query($conn, $sqlCheck, [$memberId, $bodyEnd, $bodyStart]);


$bodyPays = [];
while ($row = sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC)) {
    $bodyPays[] = $row['bodyPay'];
}

if (!empty($bodyPays)) {

    $dupText = implode(', ', $bodyPays);
    $sqlDup = "
SELECT bodyID
FROM bodyPassPay
WHERE memberId = ?
  AND deletedAt IS NULL
  AND bodyID BETWEEN ? AND ? AND deletedAt IS NULL
ORDER BY bodyID
";

$stmtDup = sqlsrv_query($conn, $sqlDup, [$memberId, $bodyStart, $bodyEnd]);

$realDup = [];
while ($r = sqlsrv_fetch_array($stmtDup, SQLSRV_FETCH_ASSOC)) {
    $realDup[] = (int)$r['bodyID'];
}
$dupText = formatBodyRanges($realDup);
    echo json_encode([
        'success' => true,
        'exists'  => true,
        'message' => "สมาชิกที่ {$memberId} ได้ชำระศพที่ {$dupText} แล้ว "
                   . "ท่านสามารถเลือกได้เฉพาะ: {$text} เท่านั้น"
    ]);
    exit;
}


/* ===== เช็คว่ามีศพค้างในช่วงที่ user กรอกไหม ===== */
// $sql = " 
// SELECT COUNT(*) AS cnt
// FROM PassMember p
// LEFT JOIN bodyPassPay b
//     ON p.bodyId = b.bodyID
//     AND b.memberId = ?
//     AND b.deletedAt IS NULL
// INNER JOIN Member m
//      ON m.id = p.memberIdDeath
// WHERE b.bodyID IS NULL       
//   AND p.bodyId >= ?
//   AND p.bodyId IN (?, ?)
// ";

// $stmt = sqlsrv_query($conn, $sql, [$memberId, $bodyId, $bodyStart, $bodyEnd]);
// $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

// if ($row['cnt'] == 2 || ($bodyEnd === $bodyStart && $row['cnt'] == 1)) {
//     echo json_encode([
//         'success' => true,
//         'exists' => false
//     ]);
//     exit;
// }

$sql = " 
SELECT COUNT(*) AS cnt
FROM PassMember p
LEFT JOIN bodyPassPay b
    ON p.bodyId = b.bodyID
    AND b.memberId = ?
    AND b.deletedAt IS NULL
INNER JOIN Member m
     ON m.id = p.memberIdDeath
WHERE b.bodyID IS NULL       
  AND p.bodyId >= ?
  AND p.bodyId BETWEEN ? AND ?

";

$stmt = sqlsrv_query($conn, $sql, [$memberId, $bodyId, $bodyStart, $bodyEnd]);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if ($row['cnt'] > 0) {
    echo json_encode([
        'success' => true,
        'exists' => false
    ]);
    exit;
}


echo json_encode([
    'success' => true,
    'exists'  => true,
    'message' => 'ท่านสามารถเลือกได้เฉพาะ: ' . $text . ' เท่านั้น',
]);
exit;
?>
