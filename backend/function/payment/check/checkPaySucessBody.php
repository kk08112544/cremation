<?php 
include(__DIR__ . '/../../../connection/conndb.php');
header('Content-Type: application/json; charset=utf-8');

$bodyStart = $_GET['bodyStart'] ?? null;
$bodyEnd   = $_GET['bodyEnd'] ?? null;

/* ===== normalize ===== */
if ($bodyStart !== null && $bodyStart !== '' && ($bodyEnd === null || $bodyEnd === '')) {
    $bodyEnd = $bodyStart;
}

/* ===== validate ===== */
if ($bodyStart === null || $bodyStart === '' || $bodyEnd === null || $bodyEnd === '') {
    echo json_encode([
        'success' => false,
        'message' => 'กรุณาระบุ bodyStart'
    ]);
    exit;
}

$bodyStart = (int)$bodyStart;
$bodyEnd   = (int)$bodyEnd;

if ($bodyStart > $bodyEnd) {
    echo json_encode([
        'success' => false,
        'message' => 'bodyStart ต้องน้อยกว่า bodyEnd'
    ]);
    exit;
}

/* ===== query นับ ===== */
$sql = "SELECT COUNT(bodyId) AS total
        FROM PassMember
        WHERE bodyId BETWEEN ? AND ?";

$sqlcheck = "SELECT bodyId
             FROM PassMember
             WHERE bodyId BETWEEN ? AND ?
             ORDER BY bodyId ASC";

$params = [$bodyStart, $bodyEnd];

/* query นับ */
$stmt = sqlsrv_query($conn, $sql, $params);
$rowCount = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

/* query ดึง bodyId */
$stmt2 = sqlsrv_query($conn, $sqlcheck, $params);

$bodyIds = [];
while ($r = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)) {
    $bodyIds[] = (int)$r['bodyId'];
}

/* ===== ฟังก์ชันจัดช่วง ===== */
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
        $result[] = ($s == $e) ? "$s" : "$s-$e";
    }

    return implode(' ', $result);
}

$paidText = formatBodyRanges($bodyIds);

/* ===== output ===== */
echo json_encode([
    'success' => true,
    'count'   => (int)$rowCount['total'],
    'bodyIds' => $bodyIds,
    'message' => $paidText !== '' ? 'ได้ชำระ ' . $paidText : 'ยังไม่มีการชำระในช่วงนี้',
       'bodyList' => formatBodyRanges($bodyIds)
]);
exit;
?>
