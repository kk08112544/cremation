<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}

include __DIR__ . '/../../backend/connection/conndb.php';

/* ================= AJAX FETCH MEMBER ================= */
if (isset($_POST['ajax']) && $_POST['ajax'] === 'getMember') {

    $memberCode = $_POST['memberCode'] ?? '';

    $sql = "SELECT m.*, d.deptID, d.deptName
FROM Member m 
INNER JOIN department d ON m.deptID = d.deptID
WHERE memberCode = ?
  AND govType ='สมาชิกนอกราชการ'
  AND m.deletedAt IS NULL
  AND status='ปกติ'";


    
    $stmt = sqlsrv_query($conn, $sql, [$memberCode]);

    if ($stmt === false) {
        echo json_encode(['success' => false]);
        exit;
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    
   
     $bId = $row['bodyId'];


    if ($row) {

      $sqlBody = "
        SELECT MIN(p.bodyId) AS bodyId
        FROM PassMember p
        LEFT JOIN bodyPassPay b
            ON p.bodyId = b.bodyID
           AND b.memberId = ?
           AND b.deletedAt IS NULL
        INNER JOIN Member m
            ON m.id = p.memberIdDeath
        WHERE b.bodyID IS NULL       
          AND p.bodyId >= ?
    ";
    
$stmtBody = sqlsrv_query($conn, $sqlBody, [$row['id'], $bId ]);
   $rowBody = sqlsrv_fetch_array($stmtBody, SQLSRV_FETCH_ASSOC);

if (!$rowBody || $rowBody['bodyId'] === null) {
    echo json_encode([
        'success' => false,
        'message' => 'สมาชิกท่านนี้ไม่ค้างชำระ'
    ]);
    exit;
}

        // echo json_encode([
        //     'success' => true,
        //     'firstName' => $row['firstName'],
        //     'lastName'  => $row['lastName'],
        //     'id'   => $row['id'],
        //     'advAllowance' => $row['advAllowance'],
        //     'department' => $row['department'],
        //     'title' => $row['title'],
        //             // 'bodyId' => $rowBody['bodyId'] ?? null

        // ]);
        echo json_encode([
    'success' => true,
    'firstName' => $row['firstName'],
    'lastName'  => $row['lastName'],
    'id'   => $row['id'],
    'advAllowance' => $row['advAllowance'],
    'deptName' => $row['deptName'],
    'title' => $row['title'],
     'deptID' => $row['deptID'],   // ✅ เพิ่ม
]);
    } 
    
    else {
        echo json_encode(['success' => false]);
    }
    exit; // ❗สำคัญมาก
} 
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Payment</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <style>
    /* body {
        margin: 0;
        background: #f4f6f8;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 120px;

    } */
    body {
        margin: 0;
        background: #f4f6f8;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        padding-top: 60px;
    }

    .form-container {

        background: #fff;
        padding: 40px;
        width: 100%;
        max-width: 900px;
        margin: 40px auto;
        /* เว้นระยะบน–ล่าง + จัดกลาง */
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .form-group.row {
        display: flex;
        gap: 15px;
    }

    .form-group.row .field {
        flex: 1;
    }

    .form-group.row input {
        width: 100%;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        /* ระยะห่าง label → input */
        font-weight: 600;
        font-size: 14px;
        color: #333;
    }


    .form-group {
        margin-bottom: 15px;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .form-group input:focus {
        outline: none;
        border-color: #007bff;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #28a745;
        border: none;
        color: #fff;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;

    }

    .logout {
        text-align: center;
        margin-top: 15px;
    }

    .logout a {
        color: #dc3545;
        text-decoration: none;
        font-size: 14px;
    }

    @media (max-width: 480px) {
        .form-container {
            padding: 20px;
        }
    }

    .form-group select {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;

    }

    /* .page-container {
        padding: 0px;
        width: 100%;
        max-width: 900px;
    } */

    .page-container {
        padding: 0;
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
    }

    .form-section {
        margin-top: 20px;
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



    .btn-cancel {
        width: 100%;
        padding: 12px;
        background: #cc1306ff;
        border: none;
        color: #fff;
        border-radius: 6px;
        cursor: pointer;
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



    /* Modal CSS */
    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }

    .modal-content {
        background: #fff;
        padding: 25px;
        width: 100%;
        max-width: 400px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .modal-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .close {
        float: right;
        font-size: 24px;
        font-weight: bold;
        cursor: pointer;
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
    <div class="page-container">
        <form action="/backend/function/payment/create/create.php" method="POST" enctype="multipart/form-data"
              onsubmit="return validateForm();">
            <div class="form-container">

                <h2>เพิ่มการชำระเงินของสมาชิกนอกราชการ</h2>

                <!-- <div class="form-group row">
                    <div class="field">
                        <input type="hidden" name="id" id="id">

                        <label for="title">คำนำหน้า</label>
                        <select id="title" class="form-control" required>
                            <option value="">-- เลือกคำนำหน้า --</option>
                            <option value="นาย">นาย</option>
                            <option value="นางสาว">นางสาว</option>
                            <option value="นาง">นาง</option>
                            <option value="อื่น">อื่นๆ</option>
                        </select>
                        <input type="hidden" name="title" id="realTitle">

                    </div>
                    <div class="field" id="otherTitleField" style="display:none;">
                        <label for="otherTitle">ระบุคำนำหน้า</label>
                        <input type="text" id="otherTitle" name="otherTitle" class="form-control"
                            placeholder="คำนำหน้าอื่น">
                    </div>
                </div> -->
                <div class="form-group row">
                    <div class="field">
                        <input type="hidden" name="id" id="id">
                        <label for="titleSelect">คำนำหน้า</label>
                        <select id="titleSelect" onchange="toggleOtherTitle(this)">
                            <option value="">-- เลือกคำนำหน้า --</option>
                            <option value="นาย">นาย</option>
                            <option value="นางสาว">นางสาว</option>
                            <option value="นาง">นาง</option>
                            <option value="other">อื่นๆ</option>
                        </select>
                    </div>
                    <div class="field" id="otherTitleBox" style="display:none;">
                        <label for="otherTitle">ระบุคำนำหน้า</label>
                        <input type="text" id="otherTitle" placeholder="กรอกคำนำหน้า">
                    </div>
                </div>
                <!-- hidden input ส่งไป backend -->
                <input type="hidden" name="title" id="titleHidden">



                <div class="form-group row">

                    <div class="field">
                        <label for="firstName">ชื่อ</label>
                        <input type="text" id="firstName" name="firstName" placeholder="ชื่อ" required>
                    </div>

                    <div class="field">
                        <label for="lastName">นามสกุล</label>
                        <input type="text" id="lastName" name="lastName" placeholder="นามสกุล" required>
                    </div>
                </div>
                <small id="fullNameError" style="color:blue;display:none"></small>

                <div class="form-group row">
                    <div class="field">
                        <label for="memberCode">รหัสสมาชิก</label>
                        <input type="text" id="memberCode" name="memberCode" placeholder="รหัสสมาชิก"
                            onblur="fetchMemberByCode()" required>

                    </div>
                    <!-- <div class="field">
                        <label for="department">สังกัดหน่วยงาน</label>
                        <input type="text" id='department' name="department" placeholder="แผนก" required>
                    </div> -->
                    <div class="field">
                        <label for="department">สังกัดหน่วยงาน</label>
                        <select id="department" name="department" class="form-control" required>
                            <option value="">-- เลือกแผนก --</option>
                            <?php 
        $sql = "SELECT deptID, deptName FROM department";
        $stmt = sqlsrv_query($conn, $sql);

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo '<option value="'.$row['deptID'].'">'.$row['deptName'].'</option>';
        }
        ?>
                        </select>
                    </div>

                </div>


                <div class="form-group row">

                    <div class="field">
                        <label for="advAllowance">เงินสงเคราะห์ล่วงหน้าเดิม</label>
                        <input type="number" name="advAllowance" id="advAllowance"
                            placeholder="เงินสงเคราะห์ล่วงหน้าเดิม" readonly>

                    </div>

                    <div class="field" id="newAdvAllowanceField" style="display:none">
                        <label for="newAdvAllowance">เงินสงเคราะห์ล่วงหน้าใหม่</label>
                        <input type="number" name="newAdvAllowance" id="newAdvAllowance"
                            placeholder="เงินสงเคราะห์ล่วงหน้าใหม่">

                        <small id="newAdvAllowanceError" style="color:red; display:none; margin-top:4px;">
                            กรุณาใส่เงินเพิ่ม เพราะค่าศพมากกว่าเงินสงเคราะห์
                        </small>
                    </div>

                </div>

                <div class="form-group row">


                    <div class="field">
                        <label for="bodyStart">ศพที่</label>
                        <input type="number" id="bodyStart" name="bodyStart" placeholder="ศพแรกของการชำระ">
                        <small id="bodyPayError" style="color:red;display:none"></small>
                    </div>

                    <div class="field">

                        <label for="bodyEnd">ถึงศพที่</label>
                        <input type="number" id="bodyEnd" name="bodyEnd" placeholder="ศพสุดท้ายของการชำระ">


                    </div>

                </div>

                <div class="form-group row">
                    <div class="field">
                        <?php
$bodyText = '';


    $bodyStart = $_POST['bodyStart'];
    $bodyEnd   = $_POST['bodyEnd'];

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

    function formatBodyRanges($numbers) {
    if (empty($numbers)) return '';

    sort($numbers);
    $result = [];
    $start = $numbers[0];
    $prev = $numbers[0];

    for ($i = 1; $i < count($numbers); $i++) {
        if ($numbers[$i] == $prev + 1) {
            $prev = $numbers[$i];
        } else {
            if ($start == $prev) {
                $result[] = $start;
            } else {
                $result[] = $start . '-' . $prev;
            }
            $start = $numbers[$i];
            $prev = $numbers[$i];
        }
    }

    if ($start == $prev) {
        $result[] = $start;
    } else {
        $result[] = $start . '-' . $prev;
    }

    return implode(', ', $result);
}


?>
                        <label for="bodyIdSort">เรียงลำดับศพ</label>
                        <input type="text" id="bodyIdSort" name="bodyIdSort" placeholder="เรียงลำดับศพ" readonly>
                    </div>

                    <div class="field">
                        <label for="totalBody">จำนวนศพ</label>
                        <input type="number" id="totalBody" name="totalBody" placeholder="จำนวนศพ" readonly>
                    </div>


                </div>


                <div class="form-group row">
                    <div class="field">
                        <label for="eachCorpse">ศพละ</label>
                        <input type="number" id="eachCorpse" value='20.00' name="eachCorpse" placeholder="ศพละ"
                            readonly>
                    </div>
                    <div class="field">
                        <label for="totalPay">เงินที่ต้องชำระ</label>
                        <input type="number" name="totalPay" id="totalPay" placeholder="เงินที่ต้องชำระ" readonly>
                    </div>

                </div>



                <div class="form-group row">
                    <div class="field">
                        <label for="calEnd">ขำระถึง</label>
                        <input type="text" name="calEnd" id="calEnd" placeholder="ชำระถึง" required>
                    </div>
                    <div class="field">
                        <label for="mark">หมายเหตุ</label>
                        <input type="text" name="mark" placeholder="หมายเหตุ">
                    </div>
                </div>

                <div style="display:flex; gap:10px; margin-top:20px;">
                    <button type="reset" class="btn-cancel">ล้างข้อมูล</button>
                    <button type="submit" class="btn-submit">เพิ่มการชำระเงิน</button>
                </div>



            </div>
        </form>

    </div>

    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>

<script>
function calculateTotalBodyFromDB() {
    const bodyStart = document.getElementById('bodyStart')?.value.trim();
    const bodyEnd = document.getElementById('bodyEnd')?.value.trim();

    // ถ้าไม่มี bodyStart ยังไม่ต้องคำนวณ
    if (!bodyStart) {
        document.getElementById('totalBody').value = '';
        document.getElementById('totalPay').value = '';
        return;
    }

    const params = new URLSearchParams({
        bodyStart: bodyStart,
        bodyEnd: bodyEnd // ว่างได้
    });

    fetch(`/backend/function/payment/check/checkPaySucessBody.php?${params.toString()}`)
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('totalBody').value = data.count;
                document.getElementById('totalPay').value = data.count * 20;
                document.getElementById('bodyIdSort').value = data.bodyList; // ✅ สำคัญ

                toggleNewAdvAllowance();
            } else {
                document.getElementById('totalBody').value = '';
                document.getElementById('totalPay').value = '';
                document.getElementById('bodyIdSort').value = '';
            }
        })
        .catch(err => {
            console.error(err);
            document.getElementById('totalBody').value = '';
            document.getElementById('totalPay').value = '';
        });
}

document.getElementById('bodyStart').addEventListener('input', calculateTotalBodyFromDB);
document.getElementById('bodyEnd').addEventListener('input', calculateTotalBodyFromDB);
</script>

<script>
function calculateTotalPay() {
    const totalBody = parseInt(document.getElementById('totalBody').value) || 0;
    document.getElementById('totalPay').value = totalBody * 20;
}

/* เรียกเมื่อ totalBody เปลี่ยน */
document.getElementById('totalBody').addEventListener('input', calculateTotalPay);
</script>
<script>
function fetchMemberByCode() {
    const memberCode = document.getElementById('memberCode').value.trim();
    if (!memberCode) return;

    fetch(window.location.href, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'ajax=getMember&memberCode=' + encodeURIComponent(memberCode)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.getElementById('firstName').value = data.firstName;
                document.getElementById('lastName').value = data.lastName;
                document.getElementById('advAllowance').value = data.advAllowance;

                // document.getElementById('department').value = data.deptName;
                document.getElementById('department').value = data.deptID;
                // document.getElementById('title').value = data.title;
                const titleSelect = document.getElementById('titleSelect');
                const otherBox = document.getElementById('otherTitleBox');
                const otherInput = document.getElementById('otherTitle');
                const hiddenInput = document.getElementById('titleHidden');

                const dbTitle = data.title;

                if (dbTitle === 'นาย' || dbTitle === 'นางสาว' || dbTitle === 'นาง') {
                    titleSelect.value = dbTitle;
                    otherBox.style.display = 'none';
                    otherInput.value = '';
                    hiddenInput.value = dbTitle;
                } else {
                    titleSelect.value = 'other';
                    otherBox.style.display = 'block';
                    otherInput.value = dbTitle;
                    hiddenInput.value = dbTitle;
                }

                document.getElementById('id').value = data.id;
                // document.getElementById('bodyStart').value = data.bodyId ?? '';
                document.getElementById('bodyIdSort').value = data.bodyIdSort ?? '';
                toggleBodyReadonly(); // ✅ เพิ่มบรรทัดนี้

                calculateTotalBodyFromDB();
            } else {
                alert(data.message || 'ไม่พบรหัสสมาชิก');
                document.getElementById('firstName').value = '';
                document.getElementById('lastName').value = '';
                document.getElementById('advAllowance').value = '';
                // document.getElementById('department').value = '';
                document.getElementById('department').value = data.deptID;
                document.getElementById('title').value = '';
                document.getElementById('id').value = '';
            }
        })
        .catch(err => {
            console.error(err);
            alert('เกิดข้อผิดพลาด');
        });
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    const advEl = document.getElementById('advAllowance');
    const totalEl = document.getElementById('totalPay');
    const newField = document.getElementById('newAdvAllowanceField');
    const newInput = document.getElementById('newAdvAllowance');
    const errorText = document.getElementById('newAdvAllowanceError');

    function toggleNewAdvAllowance() {
        if (!advEl || !totalEl || !newField || !newInput || !errorText) return;

        const adv = Number(advEl.value) || 0;
        const total = Number(totalEl.value) || 0;
        const newAdv = Number(newInput.value) || 0;

        // ❌ เงินยังไม่พอ
        if (total > adv + newAdv && total > 0) {
            newField.style.display = 'block';
            newInput.style.borderColor = 'red';
            errorText.style.display = 'block';
        }
        // ✅ เงินพอแล้ว
        else {
            newField.style.display = total > adv ? 'block' : 'none';
            newInput.style.borderColor = '#ccc';
            errorText.style.display = 'none';
        }
    }

    // listener
    if (newInput) newInput.addEventListener('input', toggleNewAdvAllowance);
    if (advEl) advEl.addEventListener('input', toggleNewAdvAllowance);
    if (totalEl) totalEl.addEventListener('input', toggleNewAdvAllowance);

    // เปิดตอนโหลดหน้า
    toggleNewAdvAllowance();

    // ให้เรียกจาก function อื่นได้
    window.toggleNewAdvAllowance = toggleNewAdvAllowance;
});
</script>


<script>
let isBodyPayDuplicate = false;
</script>

<script>
function validateForm() {

    const newAdvInput = document.getElementById('newAdvAllowance');
    const errorText = document.getElementById('newAdvAllowanceError');

    // ✅ reset ก่อนเสมอ
    newAdvInput.style.borderColor = '#ccc';
    errorText.style.display = 'none';

    if (isBodyPayDuplicate) {
        document.getElementById('bodyStart').focus();
        document.getElementById('bodyEnd').focus();
        return false;
    }

    const totalPay = Number(document.getElementById('totalPay').value) || 0;
    const advAllowance = Number(document.getElementById('advAllowance').value) || 0;
    const newAdvAllowance = Number(newAdvInput.value) || 0;

    if (totalPay > advAllowance + newAdvAllowance && totalPay > 0) {
        newAdvInput.style.borderColor = 'red';
        errorText.style.display = 'block';
        newAdvInput.focus();
        return false;
    }

    return true;
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    const newAdvInput = document.getElementById('newAdvAllowance');
    const errorText = document.getElementById('newAdvAllowanceError');

    newAdvInput.addEventListener('input', function() {

        // ✅ อ่านค่าใหม่ทุกครั้ง
        const totalPay = Number(document.getElementById('totalPay').value) || 0;
        const advAllowance = Number(document.getElementById('advAllowance').value) || 0;
        const newAdvAllowance = Number(this.value) || 0;

        // ❌ เงื่อนไข "ไม่ error" → ล้างสี
        if (totalPay <= advAllowance + newAdvAllowance || totalPay === 0) {
            this.style.borderColor = '#ccc';
            errorText.style.display = 'none';
        }
    });
});
</script>

<script>
function checkAdvAllowanceRealtime() {
    const totalPay = Number(document.getElementById('totalPay').value) || 0;
    const advAllowance = Number(document.getElementById('advAllowance').value) || 0;
    const newAdvInput = document.getElementById('newAdvAllowance');
    const newAdvAllowance = Number(newAdvInput.value) || 0;
    const errorText = document.getElementById('newAdvAllowanceError');

    // เงื่อนไขยังไม่ผ่าน
    if (totalPay + newAdvAllowance > advAllowance && totalPay > 0) {
        newAdvInput.style.borderColor = 'red';
        errorText.style.display = 'block';
    } else {
        // ✅ ผ่านแล้ว → ล้าง error
        newAdvInput.style.borderColor = '#ccc';
        errorText.style.display = 'none';
    }
}
</script>
<script>
document.getElementById('newAdvAllowance')
    .addEventListener('input', checkAdvAllowanceRealtime);
</script>

<script>
let debounceBodyPay = null;

const memberIdInput = document.getElementById('id');
const bodyStartInput = document.getElementById('bodyStart');
const bodyEndInput = document.getElementById('bodyEnd');
const bodyPayError = document.getElementById('bodyPayError');

function checkBodyPayDuplicate() {
    const bodyStart = bodyStartInput.value.trim();
    const bodyEnd = bodyEndInput.value.trim();
    const memberId = memberIdInput.value.trim();

    // bodyPayError.style.display = 'none';
    // bodyStartInput.style.borderColor = '#ccc';
    // bodyEndInput.style.borderColor = '#ccc';

    // if (!bodyStart) return;
    // // ❗ ถ้ายังไม่ครบ อย่าเพิ่งเช็ค
    // if (bodyStart === '') {
    //     document.getElementById('totalBody').value = '';
    //     document.getElementById('totalPay').value = '';
    //     document.getElementById('bodyIdSort').value = '';
    //     return;
    // }

    clearTimeout(debounceBodyPay);

    debounceBodyPay = setTimeout(() => {
        fetch(
                `/backend/function/payment/check/checkBodyPay.php?id=${encodeURIComponent(memberId)}&bodyStart=${encodeURIComponent(bodyStart)}&bodyEnd=${encodeURIComponent(bodyEnd)}`
            )
            .then(res => res.json())
            .then(data => {


                if (data.exists) {
                    isBodyPayDuplicate = true;
                    bodyPayError.innerText = data.message;
                    bodyPayError.style.display = 'block';
                    bodyStartInput.style.borderColor = 'red';
                    bodyEndInput.style.borderColor = 'red';
                    return;
                }
                if (data.success === false) {
                    isBodyPayDuplicate = true;
                    bodyPayError.innerText = data.message;
                    bodyPayError.style.display = 'block';
                    bodyStartInput.style.borderColor = 'red';
                    bodyEndInput.style.borderColor = 'red';
                    return;
                } else {
                    isBodyPayDuplicate = false;

                    bodyPayError.style.display = 'none';
                    bodyStartInput.style.borderColor = 'green';
                    bodyEndInput.style.borderColor = 'green';
                }
            })
            .catch(() => console.error('เช็คการชำระเงินไม่สำเร็จ'));
    }, 400);
}

memberIdInput.addEventListener('input', checkBodyPayDuplicate);
bodyStartInput.addEventListener('input', checkBodyPayDuplicate);
bodyEndInput.addEventListener('input', checkBodyPayDuplicate);
</script>

<script>
function toggleBodyReadonly() {
    const memberId = document.getElementById('id').value;

    const bodyStart = document.getElementById('bodyStart');
    const bodyEnd = document.getElementById('bodyEnd');

    if (memberId === '') {
        // ❌ ยังไม่มี member
        bodyStart.readOnly = true;
        bodyEnd.readOnly = true;

        bodyStart.value = '';
        bodyEnd.value = '';
        bodyStart.style.backgroundColor = '#eee';
        bodyEnd.style.backgroundColor = '#eee';
    } else {
        // ✅ มี member แล้ว
        bodyStart.readOnly = false;
        bodyEnd.readOnly = false;

        bodyStart.style.backgroundColor = '';
        bodyEnd.style.backgroundColor = '';
    }
}
</script>
<script>
window.addEventListener('load', toggleBodyReadonly);
</script>

<!-- <script>
document.getElementById('title').addEventListener('change', function () {
    if (this.value === 'อื่น') {
        document.getElementById('otherTitleField').style.display = 'block';
        document.getElementById('otherTitle').required = true;
    } else {
        document.getElementById('otherTitleField').style.display = 'none';
        document.getElementById('otherTitle').required = false;
        document.getElementById('otherTitle').value = '';
    }
});
</script> -->
<script>
function toggleOtherTitle(select) {
    const otherBox = document.getElementById("otherTitleBox");
    const otherInput = document.getElementById("otherTitle");
    const hiddenInput = document.getElementById("titleHidden");

    if (select.value === "other") {
        otherBox.style.display = "block";
        otherInput.required = true;
        hiddenInput.value = otherInput.value; // อัพเดทตอน submit
    } else {
        otherBox.style.display = "none";
        otherInput.value = "";
        otherInput.required = false;
        hiddenInput.value = select.value;
    }
}

// อัพเดท hidden input เมื่อพิมพ์ในอื่นๆ
document.getElementById("otherTitle").addEventListener("input", function() {
    document.getElementById("titleHidden").value = this.value;
});
</script>
<!-- <script>
const titleSelect = document.getElementById('title');
const otherField = document.getElementById('otherTitleField');
const otherInput = document.getElementById('otherTitle');

titleSelect.addEventListener('change', function() {
    if (this.value === 'อื่น') {
        otherField.style.display = 'block';
    } else {
        otherField.style.display = 'none';
        otherInput.value = '';
    }
});

form.addEventListener('submit', function() {
    if (titleSelect.value === 'อื่น') {
        titleSelect.value = otherInput.value.trim();
    }
});
</script>
 -->


<!-- <script>
function normalizeBodyIdSort() {
    const input = document.getElementById('bodyIdSort');
    let value = input.value.trim();

    if (!value) return;

    // แยกด้วย space หรือ comma
    let parts = value.split(/[\s,]+/);

    let numbers = [];

    parts.forEach(part => {
        if (part.includes('-')) {
            let [start, end] = part.split('-').map(Number);
            if (!isNaN(start)) numbers.push(start);
            if (!isNaN(end)) numbers.push(end);
        } else {
            let n = Number(part);
            if (!isNaN(n)) numbers.push(n);
        }
    });

    if (numbers.length === 0) return;

    const min = Math.min(...numbers);
    const max = Math.max(...numbers);

    // ถ้ามีแค่ช่วงเดียวหรือเลขเดียว → ใช้ค่าเดิม
    if (parts.length === 1) {
        input.value = value;
    } else {
        input.value = (min === max) ? String(min) : `${min}-${max}`;
    }
}
</script> -->


</html>