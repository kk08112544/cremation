<?php
/* ================== CONNECT DB ================== */
include __DIR__ . '/../../backend/connection/conndb.php';

session_set_cookie_params([
    'path' => '/',
    'httponly' => true
]);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}

/* ================== PARAM ================== */
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit  = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;




    function beToAdDate($date) {
    if (!$date) return null;

    // รองรับ Y-m-d
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        [$y, $m, $d] = explode('-', $date);
        if ((int)$y > 2400) { // เป็น พ.ศ.
            $y -= 1046;
        }
        return "$y-$m-$d";
    }

    return null;
}


$allowedLimits = [5,10,25,50,100];
if (!in_array($limit, $allowedLimits)) {
    $limit = 10;
}

if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

/* ================== SEARCH CONDITION ================== */
$where  = "WHERE  p.deletedAt IS NULL ";

// AND YEAR(p.createdAt) = YEAR(GETDATE())
//            AND MONTH(p.createdAt) = MONTH(GETDATE())

$params = [];

if ($search !== '') {
    $where .= " AND (
        CAST(p.id AS NVARCHAR) LIKE ?
        OR CAST(p.memberId AS NVARCHAR) LIKE ?
        OR m.title LIKE ?
        OR m.firstName LIKE ?
        OR m.lastName LIKE ?
        OR CAST(p.id AS NVARCHAR) LIKE ?
        OR CAST(p.advAllowance AS NVARCHAR) LIKE ?
        OR CAST(p.newAdvAllowance AS NVARCHAR) LIKE ?
        OR CAST(p.totalBody AS NVARCHAR) LIKE ?
         OR CAST(p.totalAdvAllowance AS NVARCHAR) LIKE ?
        OR p.bodyPay LIKE ?
        OR p.balance  LIKE ?
    )";

    $like   = "%{$search}%";
    $params = array_fill(0, 12, $like);
}

// 📅 date range
if ($startDate && $endDate) {
    $where .= " AND p.createdAt BETWEEN ? AND ? ";
    $params[] = $startDate . " 00:00:00";
    $params[] = $endDate   . " 23:59:59";
}

/* ================== COUNT TOTAL ================== */
$sqlCount = "
    SELECT COUNT(*) AS total
    FROM Payment p
    INNER JOIN Member m ON p.memberId = m.id
    $where
";

$stmtCount = sqlsrv_query($conn, $sqlCount, $params);
if ($stmtCount === false) {
    die(print_r(sqlsrv_errors(), true));
}

$rowCount   = sqlsrv_fetch_array($stmtCount, SQLSRV_FETCH_ASSOC);
$totalRows  = $rowCount['total'];
$totalPages = ceil($totalRows / $limit);

/* ================== DATA QUERY ================== */
$sql = "
    SELECT
       p.id AS paymentId,
            p.advAllowance AS p_advAllowance,
            p.totalPay AS totalPay,
    p.newAdvAllowance AS p_newAdvAllowance,
    p.totalBody AS totalBody,
    p.totalAdvAllowance AS totalAdvAllowance, 
    p.bodyPay AS bodyPay, 
    p.balance AS balance,
    p.calEnd AS calEnd ,
    p.mark AS mark,
    m.*
    FROM Payment p
    INNER JOIN Member m ON p.memberId = m.id
    $where
    ORDER BY p.id DESC
    OFFSET ? ROWS FETCH NEXT ? ROWS ONLY
";

$paramsData = array_merge($params, [$offset, $limit]);

$stmt = sqlsrv_query($conn, $sql, $paramsData);
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

/* ===== แยก bodyPay ===== */

$stmt2 = sqlsrv_query($conn, $sql2, [$bodyStart, $bodyEnd]);
while ($r = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)) {
    $bodyIds[] = (int)$r['bodyId'];
}

function formatBodyRanges($nums) {
    if (empty($nums)) return '';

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

    $texts = [];
    foreach ($ranges as [$s, $e]) {
        $texts[] = ($s == $e) ? $s : "$s-$e";
    }
    return implode(', ', $texts);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <style>
    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        /* h2 อยู่ตรงกลาง */
        margin: 20px;
    }

    .page-title {
        font-size: 28px;
        color: #34495e;

        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .header-action {
        width: 100%;
        display: flex;
        justify-content: flex-end;
        /* ปุ่มไปขวา */
    }


    .btn-add {
        background: #28a745;
        color: #fff;
        padding: 12px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn-cancel {
        background: #28a745;
        color: #fff;
        padding: 12px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn-add:hover {
        background: #218838;
    }

    .table-container {
        margin: 20px;
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }

    .data-table th,
    .data-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }

    .data-table th {
        background: #f4f6f8;
        font-weight: bold;
    }

    .data-table tr:hover {
        background: #f9f9f9;
    }

    .btn-cancel {
        background: #dc3545;
        /* Bootstrap Red */
        color: #fff;
        padding: 12px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: background
    }

    .btn-del {
        background: #fd7e14;
        color: #fff;
        padding: 6px 10px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
    }



    .btn-delete {
        color: #dc3545;

    }

    /* .btn-view:hover,
.btn-delete:hover {
    opacity: 0.8;
}
.btn-view,
.btn-delete {
    border-radius: 50%;
} */




    .pagination {
        display: flex;
        justify-content: center;
        margin: 20px 0;
        gap: 6px;
    }

    .pagination a,
    .pagination span {
        padding: 8px 14px;
        border: 1px solid #ddd;
        border-radius: 4px;
        text-decoration: none;
        color: #333;
        font-size: 14px;
    }

    .pagination a:hover {
        background: #007bff;
        color: #fff;
    }

    .pagination .active {
        background: #007bff;
        color: #fff;
        border-color: #007bff;
    }

    .pagination .disabled {
        color: #aaa;
        border-color: #eee;
    }

    /* Modal CSS */
    .modal {
        display: none;
        position: fixed;
        z-index: 999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 15% auto;
        padding: 20px;
        border-radius: 8px;
        width: 400px;
        text-align: center;
    }

    .modal-actions {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .close {
        float: right;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
    }

    /* Toast */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #22c55e;
        /* เขียวแบบ next.js */
        color: #fff;
        padding: 14px 20px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        opacity: 0;
        transform: translateY(-20px);
        transition: all 0.4s ease;
        z-index: 9999;
    }

    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }

    .navbar {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        height: 64px;
        margin: 0 !important;
        z-index: 2000;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
        position: fixed !important;
        top: 64px;
        /* ติดใต้ navbar */
        left: 0;
        width: 240px;
        height: calc(100vh - 64px);

        z-index: 1500;
        overflow-y: auto;
    }

    /* ===== CONTENT ===== */
    .content {
        margin-left: 240px;
        padding-top: 64px;
    }

    .swal-toast-below-navbar {
        margin-top: 80px;
        /* 🔧 ปรับตามความสูง navbar */
    }

    html,
    body {
        /* height: 100%; */
        margin: 0;
    }

    body {
        display: flex;
        flex-direction: column;
    }
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (รวม Popper.js ด้วย) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script> <!-- ภาษาไทย -->


</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>
    <br>
    <br>
    <br>

    <div class="page-header">
        <h2 class="page-title" style='text-align:center'>ลิสต์รายชื่อสมาชิกนอกราชการที่จ่ายเงินสงเคราะห์</h2>
        <div class="header-action">
            <a href="/frontend/payment/create.php" class="btn-add">+ เพิ่มการจ่ายเงิน</a>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
    <script>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: "<?= htmlspecialchars($_SESSION['success'], ENT_QUOTES) ?>",
        showConfirmButton: false,
        timer: 3000,
        customClass: {
            popup: 'swal-toast-below-navbar'
        }
    });
    </script>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div style="margin:20px; display:flex; justify-content:flex-end; gap:10px;">

        <form method="GET" id="pageForm" style="display:flex;align-items:center;gap:6px;">
            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
            <input type="hidden" name="limit" value="<?= $limit ?>">

            <label>ไปหน้า</label>
            <input type="number" name="page" min="1" max="<?= $totalPages ?>" value="<?= $page ?>"
                style="width:70px;padding:6px;border-radius:6px;border:1px solid #ccc;">
        </form>


        <!-- เลือกจำนวน -->
        <form method="GET" id="limitForm">
            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
            <select name="limit" onchange="this.form.submit()"
                style="padding:10px;border-radius:6px;border:1px solid #ccc;">
                <?php foreach ([5 ,10,25,50,100] as $l): ?>
                <option value="<?= $l ?>" <?= $limit == $l ? 'selected' : '' ?>>
                    <?= $l ?> รายการ
                </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- ค้นหา -->
        <form method="GET" id="searchForm">
            <input type="hidden" name="limit" value="<?= $limit ?>">
            <input type="search" name="search" id="searchInput" value="<?= htmlspecialchars($search) ?>"
                placeholder="ค้นหา" style="padding:10px;width:300px;border-radius:6px;border:1px solid #ccc;"
                autocomplete="off">

        </form>

    </div>



    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th rowspan="2">เลขที่</th>

                    <th rowspan="2">ชื่อ-นามสกุล</th>

                    <!-- หัวข้อหลัก -->
                    <th colspan="3">เงินสงเคราะห์</th>

                    <th rowspan="2">ศพที่ชำระ</th>
                    <th rowspan="2">จำนวนศพ</th>
                    <th rowspan="2">ยอดชำระ</th>
                    <th rowspan="2">ยอดคงเหลือ</th>

                    <th rowspan="2">คำนวณถึงเงินเดือน</th>
                    <th rowspan="2">จัดการ</th>
                </tr>
                <tr>
                    <!-- หัวข้อย่อย -->
                    <th>เดิม</th>
                    <th>ใหม่</th>
                    <th>รวม</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($totalRows > 0): ?>
                <?php $i = $offset + 1; ?>
                <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td>
                        <?= htmlspecialchars(trim($row['title'] .  ' ' .$row['firstName'] . ' ' . $row['lastName'])); ?>

                    </td>

                    <!-- เงินสงเคราะห์ -->
                    <td><?= number_format((float)$row['p_advAllowance'], 2); ?></td>
                    <td><?= number_format((float)$row['p_newAdvAllowance'], 2); ?></td>
                    <td><?= number_format(
                (float)$row['totalAdvAllowance'] ,
                2
            ); ?></td>

                    <td>
                        <?php
$bodyText = '';

if (!empty($row['bodyPay'])) {
    $parts = explode('-', $row['bodyPay']);
    $bodyStart = (int)$parts[0];
    $bodyEnd   = isset($parts[1]) ? (int)$parts[1] : (int)$parts[0];

    $sql2 = "SELECT bodyId 
             FROM PassMember 
             WHERE bodyId BETWEEN ? AND ?
             ORDER BY bodyId ASC";

    $stmt2 = sqlsrv_query($conn, $sql2, [$bodyStart, $bodyEnd]);

    $bodyIds = [];
    while ($r = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_ASSOC)) {
        $bodyIds[] = (int)$r['bodyId'];
    }

    $bodyText = formatBodyRanges($bodyIds);
}

echo htmlspecialchars($bodyText);
?>
                    </td>
                    <td><?= number_format((int)$row['totalBody']); ?></td>
                    <td><?= number_format(
                (float)$row['totalPay'],
                2
            ); ?></td>
                    <td><?= number_format(
              ( (float)$row['balance']),
                2
            ); ?></td>

                    <td><?= htmlspecialchars($row['calEnd']); ?></td>


                    <td>
                        <a href="receipt.php?id=<?= $row['paymentId'] ?>" class="btn-view">
                            <i class="fa-solid fa-receipt"></i>
                        </a>

                        <a href="#" class="btn-delete" onclick="openDeleteModal(event, <?= $row['paymentId']; ?>)">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>

                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                <tr>
                    <td colspan="10" style="text-align:center;">ไม่พบข้อมูล</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>


        <div class="pagination">

            <!-- ปุ่มก่อนหน้า -->
            <?php if ($page > 1): ?>
            <!-- <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">« ก่อนหน้า</a> -->
            <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">« ก่อนหน้า</a>
            <?php else: ?>
            <span class="disabled">« ก่อนหน้า</span>
            <?php endif; ?>

            <!-- เลขหน้า -->
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php if ($p == $page): ?>
            <span class="active"><?= $p ?></span>
            <?php else: ?>
            <!-- <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>"> -->
            <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?>">
                <?= $p ?>
            </a>
            <?php endif; ?>
            <?php endfor; ?>

            <!-- ปุ่มถัดไป -->
            <?php if ($page < $totalPages): ?>
            <!-- <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">ถัดไป »</a> -->
            <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">ถัดไป »</a>
            <?php else: ?>
            <span class="disabled">ถัดไป »</span>
            <?php endif; ?>

        </div>


    </div>


    <!-- Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p id="deleteMessage"></p>
            <div class="modal-actions">
                <button id="confirmDelete" class="btn-del">ลบ</button>
                <button id="cancelDelete" class="btn-cancel">ยกเลิก</button>
            </div>
        </div>
    </div>

</body>
<?php require_once __DIR__ . '/../components/footer.php'; ?>
<script>
const modal = document.getElementById('deleteModal');
const deleteMessage = document.getElementById('deleteMessage');
const confirmDeleteBtn = document.getElementById('confirmDelete');
const cancelDeleteBtn = document.getElementById('cancelDelete');
let deleteId = null;

function openDeleteModal(e, paymentId) {
    e.preventDefault();
    deleteId = paymentId;
    deleteMessage.textContent = `Are you sure you want to delete Id ${paymentId}?`;
    modal.style.display = 'block';
}

// ปุ่ม confirm ลบ
confirmDeleteBtn.addEventListener('click', () => {
    if (deleteId !== null) {
        window.location.href = `/backend/function/payment/delete/delete.php?id=${deleteId}`;
    }
});

// ปุ่ม cancel
cancelDeleteBtn.addEventListener('click', () => {
    modal.style.display = 'none';
});

// ปุ่ม X
document.querySelector('.close').addEventListener('click', () => {
    modal.style.display = 'none';
});

// คลิกนอก modal ปิด
window.addEventListener('click', (e) => {
    if (e.target == modal) {
        modal.style.display = 'none';
    }
});

<?php if (isset($_SESSION['success'])): ?>
const toast = document.getElementById('toast-success');
const toastMessage = document.getElementById('toast-message');

toastMessage.textContent = "<?= addslashes($_SESSION['success']); ?>";
toast.classList.add('show');

setTimeout(() => {
    toast.classList.remove('show');
}, 3000);
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
const toast = document.getElementById('toast-create');
const toastMessage = document.getElementById('toast-create-message');

toastMessage.textContent = "<?= addslashes($_SESSION['success']); ?>";
toast.classList.add('show');

setTimeout(() => {
    toast.classList.remove('show');
}, 3000);
<?php unset($_SESSION['success']); ?>
<?php endif; ?>
</script>
<script>
let searchTimer = null;

document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {
        document.getElementById('searchForm').submit();
    }, 500); // หน่วง 0.5 วิ กัน submit รัว
});
</script>

<script>
let pageTimer = null;
const pageInput = document.querySelector('#pageForm input[name="page"]');
const pageForm = document.getElementById('pageForm');

pageInput.addEventListener('input', () => {
    clearTimeout(pageTimer);

    pageTimer = setTimeout(() => {
        if (pageInput.value !== '') {
            pageForm.submit();
        }
    }, 700); // หน่วง 0.7 วิ กัน submit รัว
});
</script>


</html>