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
$selectedStatus = $_GET['status'] ?? [];


$allowedLimits = [5,10, 25, 50, 100];
if (!in_array($limit, $allowedLimits)) {
    $limit = 10;
}

if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;


/* ================== SEARCH CONDITION ================== */

// $where  = "WHERE m.deletedAt IS NULL"; // เงื่อนไขพื้นฐาน
// $params = [];

// if ($search !== '') {
//         $where = "WHERE (m.id LIKE ? OR m.memberCode LIKE ? OR title LIKE ? 
// OR firstName LIKE ? OR lastName LIKE ? 
// OR idCard LIKE ? OR dep.deptName LIKE ? 
//               OR    m.govType COLLATE Thai_CI_AI LIKE ?
// OR d.type LIKE ?
//  OR telephone LIKE ? OR sex LIKE ?   OR m.status LIKE ?) AND m.deletedAt IS NULL";
//     $like = "%{$search}%";
//     $params = [$like, $like, $like , $like, $like, $like,$like,$like,$like,$like,$like, $like];
// }

// /* ===== Status filter ===== */
// if (!empty($selectedStatus) && !in_array('ทั้งหมด', $selectedStatus)) {

//     $statusConditions = [];

//     foreach ($selectedStatus as $st) {
//         switch ($st) {
//             case 'ปกติ':
//                 $statusConditions[] = "(m.deletedAt IS NULL AND p.deathAt IS NULL AND m.status='ปกติ')";
//                 break;

//             case 'เสียชีวิต':
//                 $statusConditions[] = "p.deathAt IS NOT NULL AND m.deletedAt IS NULL AND m.status='เสียชีวิต'";
//                 break;

//             case 'ลาออก':
//                 $statusConditions[] = "m.status = N'ลาออก' AND m.deletedAt IS NULL";
//                 break;

//             case 'ตัดออก':
//                 $statusConditions[] = "m.status = N'ตัดออก' AND m.deletedAt IS NULL";
//                 break;
//         }
//     }

//     if (!empty($statusConditions)) {
//         $where .= " AND (" . implode(" OR ", $statusConditions) . ")";
//     }
// }

$whereParts = [];
$params = [];

$whereParts[] = "m.deletedAt IS NULL";

/* SEARCH */
if ($search !== '') {
    $whereParts[] = "(m.id LIKE ? OR m.memberCode LIKE ? OR title LIKE ?
        OR firstName LIKE ? OR lastName LIKE ?
        OR idCard LIKE ? OR dep.deptName LIKE ?
        OR m.govType COLLATE Thai_CI_AI LIKE ?
        OR d.type LIKE ?
        OR telephone LIKE ? OR sex LIKE ? OR m.status LIKE ?)";

    $like = "%{$search}%";
    $params = array_fill(0, 12, $like);
}

/* STATUS */
if (!empty($selectedStatus) && !in_array('ทั้งหมด', $selectedStatus)) {
    $statusConditions = [];

    foreach ($selectedStatus as $st) {
        switch ($st) {
            case 'ปกติ':
                $statusConditions[] = "(p.deathAt IS NULL AND m.status='ปกติ')";
                break;
            case 'เสียชีวิต':
                $statusConditions[] = "(p.deathAt IS NOT NULL AND m.status='เสียชีวิต')";
                break;
            case 'ลาออก':
                $statusConditions[] = "(m.status='ลาออก')";
                break;
            case 'ตัดออก':
                $statusConditions[] = "(m.status='ตัดออก')";
                break;
        }
    }

    if ($statusConditions) {
        $whereParts[] = "(" . implode(" OR ", $statusConditions) . ")";
    }
}

$where = "WHERE " . implode(" AND ", $whereParts);



/* ================== COUNT TOTAL ================== */
// $sqlCount = "SELECT COUNT(*) AS total FROM Member $where";
// $sqlCount = "
//     SELECT COUNT(DISTINCT m.id) AS total
//     FROM Member m
//     LEFT JOIN PassMember p
//         ON p.memberCode = m.memberCode
//     LEFT JOIN depositType d
//         ON d.id = m.depositTypeId
//     $where
// ";
$sqlCount = "
    SELECT COUNT(DISTINCT m.id) AS total
    FROM Member m
    LEFT JOIN PassMember p
        ON p.memberCode = m.memberCode
    LEFT JOIN depositType d
        ON d.id = m.depositTypeId
    LEFT JOIN department dep
        ON dep.deptID= m.deptID
    $where
";

//  SELECT COUNT(DISTINCT m.id) AS total
//     FROM Member m
//     LEFT JOIN PassMember p
//         ON p.memberCode = m.memberCode
//     $where

$stmtCount = sqlsrv_query($conn, $sqlCount, $params);
if ($stmtCount === false) {
    die(print_r(sqlsrv_errors(), true));
}


$rowCount = sqlsrv_fetch_array($stmtCount, SQLSRV_FETCH_ASSOC);
$totalRows  = $rowCount['total'];
$totalPages = ceil($totalRows / $limit);


/* ================== DATA QUERY ================== */
$sql = "
    SELECT 
        m.*,
        p.memberCode AS p_memberCode,
        p.deathAt, d.type,
        dep.*
    FROM Member m
    LEFT JOIN PassMember p 
        ON p.memberCode = m.memberCode
    LEFT JOIN depositType d ON d.id =  m.depositTypeId
    LEFT JOIN department dep ON dep.deptID = m.deptID
    $where
    ORDER BY m.id DESC
    OFFSET ? ROWS FETCH NEXT ? ROWS ONLY
";


// SELECT *
//     FROM Member 
//     $where
//     ORDER BY id DESC
//     OFFSET ? ROWS FETCH NEXT ? ROWS ONLY

$paramsData = array_merge($params, [$offset, $limit]);
$stmt = sqlsrv_query($conn, $sql, $paramsData);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <style>
    /* ===== NAVBAR ===== */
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
        background: #dc3545;
        /* Bootstrap Red */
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

    .btn-edit {
        background: #007bff;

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



    /* .swal-toast-below-navbar {
    margin-top: 1000px; 
} */

    /* ดัน SweetAlert2 toast ลงต่ำกว่า navbar */
    .swal2-container.swal2-top-end {
        top: 80px !important;
        /* ปรับตามความสูง navbar */
    }
    </style>
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (รวม Popper.js ด้วย) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>
    <br>
    <br>
    <br>


    <div class="page-header">
        <h2 class="page-title" style='text-align:center'>รายชื่อสมาชิก</h2>
        <div class="header-action">
            <a href="/frontend/member/create.php" class="btn-add">+ เพิ่มสมาชิก</a>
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



    <div style="
    margin:20px;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:12px;
    flex-wrap:nowrap;
">

        <!-- ไปหน้า -->
        <form method="GET" id="pageForm" style="display:flex;align-items:center;gap:6px;">
            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
            <input type="hidden" name="limit" value="<?= $limit ?>">

            <label>ไปหน้า</label>
            <input type="number" name="page" min="1" max="<?= $totalPages ?>" value="<?= $page ?>"
                style="width:70px;padding:6px;border-radius:6px;border:1px solid #ccc;">
        </form>

        <!-- สถานะสมาชิก -->
        <form method="GET" id="selectorm" style="display:flex;align-items:center;gap:6px;">


            <label style="font-weight:600;">สถานะ:</label>

            <?php
            $statuses = ['ทั้งหมด', 'ปกติ', 'เสียชีวิต', 'ลาออก', 'ตัดออก'];
            $selectedStatus = $_GET['status'] ?? [];
        ?>

            <select name="status[]" multiple onchange="this.form.submit()"
                style="min-width:180px;height:70px;border-radius:6px;padding:4px;border:1px solid #ccc;">
                <?php foreach ($statuses as $st): ?>
                <option value="<?= $st ?>" <?= in_array($st, $selectedStatus) ? 'selected' : '' ?>>
                    <?= $st ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- จำนวนรายการ -->
        <form method="GET" id="limitForm">
            <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">

            <select name="limit" onchange="this.form.submit()"
                style="padding:10px;border-radius:6px;border:1px solid #ccc;">
                <?php foreach ([5,10,25,50,100] as $l): ?>
                <option value="<?= $l ?>" <?= $limit == $l ? 'selected' : '' ?>>
                    <?= $l ?> รายการ
                </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- ค้นหา -->
        <!-- <form method="GET" id="searchForm">
        <input type="hidden" name="limit" value="<?= $limit ?>">

        <input type="search" name="search"  value="<?= htmlspecialchars($search) ?>"
            placeholder="ค้นหา ชื่อ นามสกุล เลขบัตรประชาชน รหัสสมาชิก แผนก โทรศัพท์ ประเภทเจ้าหน้าที่รัฐ"
            style="padding:10px;width:420px;border-radius:6px;border:1px solid #ccc;"
            autocomplete="off">
    </form> -->
        <!-- <form method="GET" id="searchForm">
            <input type="hidden" name="limit" value="<?= $limit ?>">
            <input type="search" name="search" id="searchInput" value="<?= htmlspecialchars($search) ?>"
                placeholder="ค้นหา ชื่อ นามสกุล เลขบัตรประชาชน โทรศัพท์มือถือ ประเภทเจ้าหน้าที่รัฐ เบอร์โต๊ะทำงาน"
                style="padding:10px;width:700px;border-radius:6px;border:1px solid #ccc;" autocomplete="off">
        </form> -->
        <form method="GET" id="searchForm">
            <?php foreach ($selectedStatus as $st): ?>
            <input type="hidden" name="status[]" value="<?= htmlspecialchars($st) ?>">
            <?php endforeach; ?>

            <input type="hidden" name="limit" value="<?= $limit ?>">
            <input type="search" name="search" id="searchInput" value="<?= htmlspecialchars($search) ?>"
                placeholder="ค้นหา ชื่อ นามสกุล เลขบัตรประชาชน แผนก โทรศัพท์มือถือ ประเภทเจ้าหน้าที่รัฐ เบอร์โต๊ะทำงาน"
                style="padding:10px;width:700px;border-radius:6px;border:1px solid #ccc;" autocomplete="off">
        </form>

    </div>




    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>เลขที่</th>
                    <th>รหัสสมาชิก</th>
                    <th>คำนำหน้า</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>เลขบัตรประชาชน</th>
                    <th>แผนก</th>
                    <th>โทรศัพท์</th>
                    <th>เพศ</th>
                    <th>ประเภทเจ้าหน้าที่รัฐ</th>
                    <th>หมายเหตุ</th>
                    <th>ยอดเงิน</th>
                    <th>รายการ</th>
                    <th>สถานะ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($totalRows > 0): ?>
                <?php $i = $offset + 1; ?>
                <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= htmlspecialchars($row['memberCode']); ?></td>
                    <td><?= htmlspecialchars($row['title']); ?></td>

                    <td>

                        <?= htmlspecialchars(trim($row['firstName'] . ' ' . $row['lastName'])); ?>

                    </td>

                    <td><?= htmlspecialchars($row['idCard']); ?></td>
                    <td><?= htmlspecialchars($row['deptName']); ?></td>
                    <td><?= htmlspecialchars($row['telephone']); ?></td>
                    <td> <?= $row['sex'] === 'male' ? 'ชาย' : ($row['sex'] === 'female' ? 'หญิง' : '-') ?></td>
                    <td><?= htmlspecialchars($row['govType']); ?></td>
                    <td><?= empty($row['mark']) ? '-' : htmlspecialchars($row['mark']); ?></td>
                    <td><?= number_format(
              ( (float)$row['advAllowance']),
                2
            ); ?></td>


                    <td>
                        <?php if ($row['govType'] === 'สมาชิกนอกราชการ' && $row['deathAt'] === null && $row['status'] === 'ปกติ'): ?>
                        <a href="payById.php?id=<?= $row['id']; ?>" class="text-success"
                            style="text-decoration: underline;">
                            <i class="fa-solid fa-circle-check"></i>
                        </a>
                        <a href="notPay.php?id=<?= $row['id']; ?>" class="text-danger">
                            <i class="fa-solid fa-xmark" style="color: red; font-size: 24px;"></i>
                        </a>
                        <?php else: ?>
                        -
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php
$status = $row['status'];

$styles = [
    'ลาออก'   => 'background:#fdecea;color:#c62828;',
    'ปกติ'    => 'background:#e8f5e9;color:#2e7d32;',
    'เสียชีวิต' => 'background:#eeeeee;color:#000;',
    'ตัดออก'  => 'background:#fff8e1;color:#f9a825;',
];

if (isset($styles[$status])): ?>
                        <span style="
        <?= $styles[$status] ?>
        padding:2px 8px;
        border-radius:12px;
        font-size:13px;
        font-weight:bold;
    ">
                            <?= htmlspecialchars($status) ?>
                        </span>
                        <?php else: ?>
                        <?= htmlspecialchars($status) ?>
                        <?php endif; ?>
                    </td>

                    <td>

                        <?php if ($row['deathAt'] === null && $row['status'] !=='เสียชีวิต') : ?>
                        <a href="update.php?id=<?= $row['id']; ?>">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        <a href="#" class="btn-delete" onclick="openDeleteModal(event, <?= $row['id']; ?>)">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                        <?php else: ?>
                        -
                        <?php endif; ?>





                    </td>
                </tr>
                <?php endwhile; ?>

                <?php else: ?>
                <tr>
                    <td colspan="9" style="text-align:center;">ไม่พบข้อมูล</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php
$statusQuery = '';
if (!empty($selectedStatus)) {
    foreach ($selectedStatus as $st) {
        $statusQuery .= '&status[]=' . urlencode($st);
    }
}
?>
        <div class="pagination">

            <!-- ก่อนหน้า -->
            <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?><?= $statusQuery ?>">
                « ก่อนหน้า
            </a>
            <?php endif; ?>

            <!-- เลขหน้า -->
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php if ($p == $page): ?>
            <span class="active"><?= $p ?></span>
            <?php else: ?>
            <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?><?= $statusQuery ?>">
                <?= $p ?>
            </a>
            <?php endif; ?>
            <?php endfor; ?>

            <!-- ถัดไป -->
            <?php if ($page < $totalPages): ?>
            <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&limit=<?= $limit ?><?= $statusQuery ?>">
                ถัดไป »
            </a>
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
    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>
<script>
const modal = document.getElementById('deleteModal');
const deleteMessage = document.getElementById('deleteMessage');
const confirmDeleteBtn = document.getElementById('confirmDelete');
const cancelDeleteBtn = document.getElementById('cancelDelete');
let deleteId = null;

function openDeleteModal(e, id) {
    e.preventDefault();
    deleteId = id;
    deleteMessage.textContent = `Are you sure you want to delete Id ${id}?`;
    modal.style.display = 'block';
}

// ปุ่ม confirm ลบ
confirmDeleteBtn.addEventListener('click', () => {
    if (deleteId !== null) {
        window.location.href = `/backend/function/member/delete/delete.php?id=${deleteId}`;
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