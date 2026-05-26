<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}

include __DIR__ . '/../../backend/connection/conndb.php';

if (!isset($_GET['id'])) {
    die("Id Not Found");
}

$id = (int)$_GET['id'];

// ==================== Fetch Member + Giver ====================
$sql = "
SELECT
    m.*,
    m.depositTypeID AS depositTypeId, -- ⭐ สำคัญมาก
    PassMember.deathAt,
    g.id        AS givenId,
    g.title     AS giveTitle,
    g.firstName AS giveFirstName,
    g.lastName  AS giveLastName,
    g.relation  AS giveRelation,
    d.type      AS depositTypeName,
    dep.deptName

FROM Member m
LEFT JOIN PassMember 
    ON m.id = PassMember.memberIdDeath
LEFT JOIN depositType d 
    ON d.id = m.depositTypeID
LEFT JOIN memberGive g
    ON m.id = g.memberId
   AND g.deletedAt IS NULL
LEFT JOIN department dep
ON m.deptID = dep.deptID
WHERE m.id = ?


";

$stmt = sqlsrv_query($conn, $sql, [$id]);
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$member = null;
$givers = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    if (!$member) {
        $member = $row;
    }

    if (!empty($row['giveFirstName'])) {
        $givers[] = [
              'givenId'       => $row['givenId'],   // ⭐ เพิ่มบรรทัดนี้
              'giveTitle'    => $row['giveTitle'],
             'giveFirstName' => $row['giveFirstName'],
            'giveLastName'  => $row['giveLastName'],
            'giveRelation'  => $row['giveRelation']
        ];
    }
}


?>
<?php
$defaultTitles = ['นาย', 'นางสาว', 'นาง'];
$isOtherTitle = !in_array($member['title'], $defaultTitles);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Updated Member</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script> <!-- Thai locale -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">

    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js">
    </script>


    <style>
    /* * {
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    } */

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
        padding-top: 64px;
        /* ความสูง navbar */
    }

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


    .btn-edit {
        background: #0d6efd;
        border: none;
        color: #fff;
        padding: 6px 10px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
        margin-right: 5px;
    }

    .btn-edit:hover {
        background: #0b5ed7;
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

    .giver-card {
        background: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .btn-edit,
    .btn-remove {
        margin-left: auto;
    }

    /* ให้ปุ่มเรียงชิดขวาและติดกัน */
    .btn-remove {
        margin-left: 6px;
    }


    .giver-info {
        font-size: 15px;
        color: #333;
    }

    .giver-info span {
        display: block;
        font-size: 14px;
        color: #555;
    }

    .btn-remove {
        background: #dc3545;
        border: none;
        color: #fff;
        padding: 6px 10px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-remove:hover {
        background: #b02a37;
    }

    .input-error {
        border: 1px solid red !important;
    }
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
    <!-- onsubmit="return validateForm()" -->
    <div class="page-container">
        <form id="memberForm" action="/backend/function/member/update/update.php" method="POST"
            enctype="multipart/form-data" onsubmit="return validateForm()">

            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="form-container">

                <h2>แก้ไขสมาชิก</h2>



                <div class="form-group row">

                    <div class="field">
                        <label for="title_select">คำนำหน้า</label>
                        <select name="title_select" id="title_select" onchange="toggleOtherTitle(this)">
                            <option value="">-- เลือกคำนำหน้า --</option>
                            <option value="นาย" <?= $member['title']=='นาย'?'selected':'' ?>>นาย</option>
                            <option value="นางสาว" <?= $member['title']=='นางสาว'?'selected':'' ?>>นางสาว</option>
                            <option value="นาง" <?= $member['title']=='นาง'?'selected':'' ?>>นาง</option>
                            <option value="other" <?= $isOtherTitle ? 'selected' : '' ?>>อื่นๆ</option>
                        </select>
                    </div>
                    <input type="hidden" name="title" id="title">
                    <div class="field" id="otherTitleBox"
                        style="<?= $isOtherTitle ? 'display:block;' : 'display:none;' ?>">

                        <label for="title_other">ระบุคำนำหน้า</label>
                        <input type="text" name="title_other" id="title_other"
                            value="<?= $isOtherTitle ? htmlspecialchars($member['title']) : '' ?>"
                            placeholder="กรอกคำนำหน้า">
                    </div>
                </div>


                <div class="form-group row">

                    <div class="field">
                        <label for="firstName">ชื่อ</label>
                        <input type="text" id="firstName" name="firstName"
                            value="<?= htmlspecialchars($member['firstName']) ?>" required>
                    </div>

                    <div class="field">
                        <label for="lastName">นามสกุล</label>
                        <input type="text" id="lastName" name="lastName"
                            value="<?= htmlspecialchars($member['lastName']) ?>" required>
                    </div>
                </div>
                <small id="fullNameError" style="color:blue;display:none"></small>

                <div class="form-group row">
                    <div class="field">
                        <label for="idCard">เลขบัตรประชาชน</label>
                        <input type="text" id="idCard" name="idCard" value="<?= htmlspecialchars($member['idCard']) ?>"
                            maxlength='13' required readonly>

                    </div>
                    <div class="field">
                        <label for="department">สังกัดหน่วยงาน</label>
                        <select id="department" name="department" class="form-control" required>
                            <option value="">-- แผนก --</option>
                            <?php 
    include __DIR__ . '/../../backend/connection/conndb.php';

    $sql = "SELECT deptID, deptName FROM department";
    $stmt = sqlsrv_query($conn, $sql);

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $selected = ($row['deptName'] == $member['deptName']) ? 'selected' : '';
        echo '<option value="'.$row['deptID'].'" '.$selected.'>'.$row['deptName'].'</option>';
    }
    ?>
                        </select>
                    </div>
                </div>

                <div class="form-group row">

                    <div class="field">

                        <label for="memberCode">รหัสสมาชิก</label>
                        <input type="text" id="memberCode" name="memberCode" placeholder="รหัสสมาชิก"
                            value="<?= htmlspecialchars($member['memberCode']) ?>" readonly>

                    </div>
                    <div class="field">

                        <label for="dateOfBirth">วันเกิด</label>
                        <input type="text" id="dateOfBirth" name="dateOfBirth" value="<?=
           $member['dateOfBirth']
           ? (
               $member['dateOfBirth'] instanceof DateTime
                   ? $member['dateOfBirth']->modify('+543 years')->format('d/m/Y')
                   : date('d/m/Y', strtotime($member['dateOfBirth'] . ' +543 years'))
           )
           : ''
       ?>" required>


                    </div>

                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="dateofApply">วันที่สมัคร</label>
                        <input type="text" id="dateofApply" name="dateofApply" value="<?=
           $member['dateofApply']
           ? (
               $member['dateofApply'] instanceof DateTime
                   ? $member['dateofApply']->modify('+543 years')->format('d/m/Y')
                   : date('d/m/Y', strtotime($member['dateofApply'] . ' +543 years'))
           )
           : ''
       ?>" readonly onkeydown="return true;">

                    </div>
                    <div class="field">
                        <label for="ageofApply">อายุขณะสมัคร</label>
                        <input type="number" id="ageofApply" name="ageofApply" readonly>
                    </div>

                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="ageMember">อายุของการเป็นสมาชิก</label>
                        <input type="number" id="ageMember" name="ageMember" value='0' readonly>
                    </div>

                    <div class="field">

                        <label for="workingYear">วันเดือนปีที่ทำงาน</label>
                        <input type="text" id="workingYear" name="workingYear" value="<?=
           $member['workingYear']
           ? (
               $member['workingYear'] instanceof DateTime
                   ? $member['workingYear']->modify('+543 years')->format('d/m/Y')
                   : date('d/m/Y', strtotime($member['workingYear'] . ' +543 years'))
           )
           : ''
       ?>" required>


                    </div>
                </div>


                <div class="form-group">
                    <label for="address">ที่อยู่</label>
                    <input type="text" name="address" value="<?= htmlspecialchars($member['address']) ?>" required>
                </div>
                <div class="form-group row">
                    <div class="field">
                        <label for="telephone">เบอร์โทรศัพท์บ้าน</label>
                        <input type="text" id="telephone" name="telephone"
                            value="<?= htmlspecialchars($member['telephone']) ?>" readonly>
                        <small id="telephoneError" style="color:red;display:none"></small>
                    </div>
                    <div class="field">
                        <label for="mobilephone">เบอร์โทรศัพท์มือถือ</label>
                        <input type="text" id="mobilephone" name="mobilephone"
                            value="<?= htmlspecialchars($member['mobilephone']) ?>" readonly>
                        <small id="mobilephoneError" style="color:red;display:none"></small>
                    </div>

                </div>

                <div class="form-group row">
                    <div class="field">
                        <label>ประเภทสมาชิก</label>
                        <select name="govType" id="govType" required>
                            <option value="">-- ประเภทสมาชิก --</option>
                            <option value="ข้าราชการ" <?= $member['govType']=='ข้าราชการ'?'selected':'' ?>>ข้าราชการ
                            </option>
                            <option value="ลูกจ้างประจำ" <?= $member['govType']=='ลูกจ้างประจำ'?'selected':'' ?>>
                                ลูกจ้างประจำ</option>
                            <option value="พนักงานราชการ" <?= $member['govType']=='พนักงานราชการ'?'selected':'' ?>>
                                พนักงานราชการ</option>
                            <option value="ข้าราชการบำนาญ" <?= $member['govType']=='ข้าราชการบำนาญ'?'selected':'' ?>>
                                ข้าราชการบำนาญ</option>
                            <option value="ลูกจ้างบำเหน็จรายเดือน"
                                <?= $member['govType']=='ลูกจ้างบำเหน็จรายเดือน'?'selected':'' ?>>ลูกจ้างบำเหน็จรายเดือน
                            </option>
                            <option value="สมาชิกนอกราชการ" <?= $member['govType']=='สมาชิกนอกราชการ'?'selected':'' ?>>
                                สมาชิกนอกราชการ</option>
                        </select>

                        <input type="hidden" name="govTypeChanged" id="govTypeChanged" value="0">
                    </div>
                    <div class="field">
                        <label for="depositType">ประเภทการเรียกเก็บ</label>

                        <select name="depositType" id="depositType" required>
                            <option value="">-- ประเภทการเรียกเก็บ --</option>

                            <?php
    $sql = "SELECT id, type FROM depositType WHERE deletedAt IS NULL";
    $stmt = sqlsrv_query($conn, $sql);

    if ($stmt) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $selected = ($row['id'] == $member['depositTypeId']) ? 'selected' : '';
            ?>
                            <option value="<?= htmlspecialchars($row['id']) ?>" <?= $selected ?>>
                                <?= htmlspecialchars($row['type']) ?>
                            </option>
                            <?php
        }
    }
    ?>
                        </select>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="field">
                        <label for="bodyId">เริ่มเก็บตั้งแต่ศพที่</label>
                        <input type="number" name="bodyId" id="bodyId"
                            value="<?= htmlspecialchars($member['bodyId']) ?>" placeholder="เริ่มเก็บตั้งแต่ศพที่">
                        <small id="bodyIdError" style="color:red;display:none"></small>

                    </div>

                    <div class="field">
                        <label for="huswife">สามีภรรยา</label>
                        <input type="text" name="huswife" value="<?= htmlspecialchars($member['huswife']) ?>">
                    </div>
                </div>


                <div class="form-group row">
                    <div class="field">
                        <label>เพศ</label>
                        <select name="sex" required>
                            <option value="">-- เพศ --</option>
                            <option value="male" <?= $member['sex']=='male'?'selected':'' ?>>ชาย</option>
                            <option value="female" <?= $member['sex']=='female'?'selected':'' ?>>หญิง</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="mark">หมายเหตุ</label>
                        <input type="text" name="mark" value="<?= htmlspecialchars($member['mark']) ?>">

                    </div>
                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="appFee">เงินค่าสมัคร</label>
                        <input type="number" name="appFee" value='10.00' placeholder="เงินค่าสมัคร" readonly>
                    </div>

                    <div class="field">
                        <label for="advAllowance">เงินสงเคราะห์ล่วงหน้า</label>
                        <input type="number" name="advAllowance" id="advAllowance"
                            value="<?= htmlspecialchars($member['advAllowance']) ?>" placeholder="เงินสงเคราะห์ล่วงหน้า"
                            required>
                    </div>
                </div>
                <div class="form-group">



                    <label>สถานะสมาชิก</label>

                    <select name="status" id="status" required>
                        <option value="">-- สถานะสมาชิก --</option>
                        <option value="ปกติ" <?= $member['status']=='ปกติ'?'selected':'' ?>>ปกติ</option>
                        <option value="ลาออก" <?= $member['status']=='ลาออก'?'selected':'' ?>>ลาออก</option>
                        <option value="ตัดออก" <?= $member['status']=='ตัดออก'?'selected':'' ?>>ตัดออก</option>
                        <option value="เสียชีวิต"
                            <?= (!empty($member['deathAt']) || $member['status']=='เสียชีวิต') ? 'selected' : '' ?>>
                            เสียชีวิต
                        </option>
                    </select>



                </div>
                <div class="form-group row">
                    <div class="field">
                        <label for="terminatedAt">วันที่พ้นสภาพ</label>
                        <input type="text" id="terminatedAt" name="terminatedAt" value="<?= 
                !empty($member['terminatedAt'])
                ? (
                    $member['terminatedAt'] instanceof DateTime
                        ? $member['terminatedAt']->modify('+543 years')->format('d/m/Y')
                        : date('d/m/Y', strtotime($member['terminatedAt'].' +543 years'))
                )
                : ''
            ?>" placeholder="วัน/เดือน/ปี" readonly>
                        <small id="terminatedAtError" style="color:red; display:none;">
                            ต้องกรอกวันที่พ้นสภาพ
                        </small>
                    </div>
                    <div class="field">
                        <label for="deathAt">วันที่เสียชีวิต</label>
                        <input type="text" id="deathAt" name="deathAt" value="<?= 
                !empty($member['deathAt'])
                ? (
                    $member['deathAt'] instanceof DateTime
                        ? $member['deathAt']->modify('+543 years')->format('d/m/Y')
                        : date('d/m/Y', strtotime($member['deathAt'].' +543 years'))
                )
                : ''
            ?>" placeholder="วัน/เดือน/ปี" readonly>
                        <small id="deathAtError" style="color:red; display:none;">
                            กรุณากรอกวันที่เสียชีวิต
                        </small>
                    </div>


                </div>
                <div class="form-group">

                    <label>อัปโหลดเอกสาร (PDF, max 2MB)</label>
                    <input type="file" name="file" accept="application/pdf">
                    <?php if (!empty($member['fileUrl'])): ?>
                    <p>ไฟล์ปัจจุบัน: <a href="/../../../../../<?= htmlspecialchars($member['fileUrl']) ?>"
                            target="_blank">ดาวน์โหลด</a></p>
                    <?php endif; ?>




                </div>



            </div>
            <div class="form-container">

                <div class="page-header">
                    <h2 class="page-title" style='text-align:center'>ผู้รับเงินสงเคราะห์</h2>
                    <div class="header-action">
                        <button type="button" id="btnAddGiver" class="btn-add" onclick="openGiverModal()">+
                            เพิ่มผู้รับเงินสงเคราะห์</a>
                    </div>
                </div>

                <div class="form-section" id="giverList">
                    <?php foreach ($givers as $i => $g): ?>
                    <div class="giver-card" data-index="<?= $i+1 ?>">
                        <div class="giver-info">
                            <strong>
                                <?= $i+1 ?>.
                                <?= htmlspecialchars($g['giveTitle']) ?>
                                <?= htmlspecialchars($g['giveFirstName']) ?>
                                <?= htmlspecialchars($g['giveLastName']) ?>

                            </strong>
                            <span>ความสัมพันธ์: <?= htmlspecialchars($g['giveRelation']) ?></span>

                            <input type="hidden" name="giverId[]" value="<?= (int)$g['givenId'] ?>">
                            <input type="hidden" name="giverIndex[]" value="<?= $i+1 ?>">
                            <input type="hidden" name="giverTitle[]"
                                value="<?= htmlspecialchars($g['giveTitle'] ?? '') ?>">
                            <input type="hidden" name="giverFirstName[]"
                                value="<?= htmlspecialchars($g['giveFirstName']) ?>">
                            <input type="hidden" name="giverLastName[]"
                                value="<?= htmlspecialchars($g['giveLastName']) ?>">
                            <input type="hidden" name="giverRelation[]"
                                value="<?= htmlspecialchars($g['giveRelation']) ?>">
                        </div>

                        <button type="button" class="btn-edit" onclick="editGiver(this)">แก้ไข</button>
                        <button type="button" class="btn-remove" onclick="removeGiver(this)">ลบ</button>
                    </div>
                    <?php endforeach; ?>


                </div>


                <button type="submit" class="btn-submit">บันทึกสมาชิก</button>

            </div>


    </div>
    </form>

    </div>
    <!-- Giver Modal -->
    <div id="giverModal" class="modal"
        style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;">
        <div class="modal-content">
            <h3 style="text-align:center;margin-bottom:15px;">เพิ่มผู้รับเงินสงเคราะห์</h3>
            <div class="form-group">
                <label>ระบุคำนำหน้า</label>
                <select id="giverTitleSelect" onchange="toggleOtherTitleGiver(this)">
                    <option value="">-- เลือกคำนำหน้า --</option>
                    <option value="นาย">นาย</option>
                    <option value="นางสาว">นางสาว</option>
                    <option value="นาง">นาง</option>
                    <option value="other">อื่นๆ</option>
                </select>

            </div>

            <div class="form-group">
                <div id="giverOtherTitleBox" style="display:none;">
                    <label>ระบุคำนำหน้า</label>
                    <input type="text" id="giverOtherTitle" placeholder="กรอกคำนำหน้า">
                </div>
            </div>


            <div class="form-group">
                <label>ชื่อ</label>
                <input type="text" name="firstName" id="giverFirstName" placeholder="ชื่อ" required>
            </div>

            <div class="form-group">
                <label>นามสกุล</label>
                <input type="text" name="lastName" id="giverLastName" placeholder="นามสกุล" required>
            </div>

            <div class="form-group">
                <label>ความสัมพันธ์</label>
                <input type="text" name="relation" id="giverRelation" placeholder="เกี่ยวข้อง" required>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-submit" onclick="addGiver()">เพิ่ม</button>
                <button type="button" class="btn-cancel" onclick="closeGiverModal()">ยกเลิก</button>
            </div>
        </div>
    </div>

    <!-- Confirm Delete Modal -->
    <div id="confirmDeleteModal" class="modal">
        <div class="modal-content">
            <h3 style="text-align:center;margin-bottom:15px;">
                ยืนยันการลบ
            </h3>

            <!-- <p style="text-align:center;">
                คุณแน่ใจหรือไม่ว่าต้องการลบรายการนี้?
            </p> -->
            <p style="text-align:center;font-size:16px;">
                ต้องการลบผู้รับเงินสงเคราะห์ลำดับที่
                <strong id="deleteIndexText" style="color:red;"></strong>
                ใช่หรือไม่
            </p>

            <div class="modal-actions">
                <button type="button" class="btn-submit" onclick="confirmDelete()">
                    ยืนยัน
                </button>
                <button type="button" class="btn-cancel" onclick="closeConfirmModal()">
                    ยกเลิก
                </button>
            </div>
        </div>
    </div>
    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>
<script>
let deleteTarget = null;
let editTarget = null;

/* ===================== MODAL ===================== */
function openGiverModal() {
    document.getElementById('giverModal').style.display = 'flex';
}

function closeGiverModal() {
    document.getElementById('giverModal').style.display = 'none';
    clearGiverForm();
    editTarget = null;
}

function clearGiverForm() {
    document.getElementById('giverTitleSelect').value = '';
    document.getElementById('giverOtherTitle').value = '';
    document.getElementById('giverOtherTitleBox').style.display = 'none';
    // document.getElementById('firstName').value = '';
    // document.getElementById('lastName').value = '';
    // document.getElementById('relation').value = '';
    document.getElementById('giverFirstName').value = '';
    document.getElementById('giverLastName').value = '';
    document.getElementById('giverRelation').value = '';
}


/* ===================== ADD / EDIT ===================== */
function addGiver() {
    const titleSelect = document.getElementById('giverTitleSelect');
    const otherTitleInput = document.getElementById('giverOtherTitle');

    let title = '';
    if (titleSelect.value === 'other') {
        title = otherTitleInput.value.trim();
    } else {
        title = titleSelect.value;
    }

    // const firstName = document.getElementById('firstName').value.trim();
    // const lastName = document.getElementById('lastName').value.trim();
    // const relation = document.getElementById('relation').value.trim();
    const firstName = document.getElementById('giverFirstName').value.trim();
    const lastName = document.getElementById('giverLastName').value.trim();
    const relation = document.getElementById('giverRelation').value.trim();

    if (!title || !firstName || !lastName || !relation) {
        alert('กรุณากรอกข้อมูลให้ครบ');
        return;
    }

    // ✏️ แก้ไข
    if (editTarget) {
        const oldId = editTarget
            .querySelector('input[name="giverId[]"]')
            ?.value || '';
        editTarget.querySelector('.giver-info').innerHTML =
            renderGiverInfo(editTarget.dataset.index, title, firstName, lastName, relation, oldId);
        closeGiverModal();
        return;
    }

    // ➕ เพิ่มใหม่
    const container = document.getElementById('giverList');
    const index = container.children.length + 1;

    const card = document.createElement('div');
    card.className = 'giver-card';
    card.dataset.index = index;

    card.innerHTML = `
        <div class="giver-info">
            ${renderGiverInfo(index, title, firstName, lastName, relation)}
        </div>
        <button type="button" class="btn-edit" onclick="editGiver(this)">แก้ไข</button>
        <button type="button" class="btn-remove" onclick="removeGiver(this)">ลบ</button>
    `;

    container.appendChild(card);
    closeGiverModal();
}



/* ===================== RENDER ===================== */
function renderGiverInfo(index, title, firstName, lastName, relation, giverId) {
    return `
        <strong>${index}. ${title} ${firstName} ${lastName}</strong>
        <span>ความสัมพันธ์: ${relation}</span>

        <input type="hidden" name="giverId[]" value="${giverId}">
        <input type="hidden" name="giverIndex[]" value="${index}">
        <input type="hidden" name="giverTitle[]" value="${title}">
        <input type="hidden" name="giverFirstName[]" value="${firstName}">
        <input type="hidden" name="giverLastName[]" value="${lastName}">
        <input type="hidden" name="giverRelation[]" value="${relation}">
    `;
}



/* ===================== EDIT ===================== */
function editGiver(btn) {
    editTarget = btn.closest('.giver-card');
    const info = editTarget.querySelector('.giver-info');
    const id = info.querySelector('input[name="giverId[]"]').value;
    const title = info.querySelector('input[name="giverTitle[]"]').value;
    const firstName = info.querySelector('input[name="giverFirstName[]"]').value;
    const lastName = info.querySelector('input[name="giverLastName[]"]').value;
    const relation = info.querySelector('input[name="giverRelation[]"]').value;

    const titleSelect = document.getElementById('giverTitleSelect');
    const otherTitleBox = document.getElementById('giverOtherTitleBox');
    const otherTitleInput = document.getElementById('giverOtherTitle');

    // ค่า default
    titleSelect.value = '';
    otherTitleInput.value = '';
    otherTitleBox.style.display = 'none';

    // 🔑 เช็คว่าคำนำหน้าอยู่ใน select หรือไม่
    const hasOption = [...titleSelect.options].some(opt => opt.value === title);

    if (hasOption) {
        // นาย / นาง / นางสาว
        titleSelect.value = title;
    } else {
        // อื่นๆ
        titleSelect.value = 'other';
        otherTitleBox.style.display = 'block';
        otherTitleInput.value = title;
    }

    // document.getElementById('firstName').value = firstName;
    // document.getElementById('lastName').value = lastName;
    // document.getElementById('relation').value = relation;
    document.getElementById('giverFirstName').value = firstName;
    document.getElementById('giverLastName').value = lastName;
    document.getElementById('giverRelation').value = relation;


    openGiverModal();
}




/* ===================== DELETE ===================== */
// function removeGiver(btn) {
//     deleteTarget = btn.closest('.giver-card');
//     document.getElementById('confirmDeleteModal').style.display = 'flex';
// }
function removeGiver(btn) {
    deleteTarget = btn.closest('.giver-card');

    const index = deleteTarget.dataset.index;
    document.getElementById('deleteIndexText').innerText = index;

    document.getElementById('confirmDeleteModal').style.display = 'flex';
}

function confirmDelete() {
    if (deleteTarget) {
        deleteTarget.remove();
        deleteTarget = null;
        reorderGivers();
        toggleAddButton();
    }
    closeConfirmModal();
}

function closeConfirmModal() {
    document.getElementById('confirmDeleteModal').style.display = 'none';
}

/* ===================== UTIL ===================== */
function reorderGivers() {
    const cards = document.querySelectorAll('.giver-card');
    cards.forEach((card, index) => {
        const info = card.querySelector('.giver-info');
        const giverId = info.querySelector('input[name="giverId[]"]')?.value || '';
        const title = info.querySelector('input[name="giverTitle[]"]').value;
        const firstName = info.querySelector('input[name="giverFirstName[]"]').value;
        const lastName = info.querySelector('input[name="giverLastName[]"]').value;
        const relation = info.querySelector('input[name="giverRelation[]"]').value;

        card.dataset.index = index + 1;
        info.innerHTML = renderGiverInfo(index + 1, title, firstName, lastName, relation, giverId);
    });
}

function toggleAddButton() {
    const btn = document.getElementById('btnAddGiver');
    const count = document.querySelectorAll('.giver-card').length;
    btn.style.display = count >= 4 ? 'none' : 'inline-block';
}


function toggleOtherTitleGiver(select) {
    const otherBox = document.getElementById('giverOtherTitleBox');
    const otherInput = document.getElementById('giverOtherTitle');

    if (select.value === "other") {
        otherBox.style.display = "block";
        otherInput.required = true;
    } else {
        otherBox.style.display = "none";
        otherInput.value = "";
        otherInput.required = false;
    }
}

// ใน addGiver()
const titleSelect = document.getElementById('giverTitle');
const otherTitleInput = document.getElementById('giverTitle');
const title = titleSelect.value === 'other' ? otherTitleInput.value.trim() : titleSelect.value;
</script>



<!-- คำนวณอายุสมาชิก -->
<script>
function calculateMemberAge() {
    const apply = document.getElementById('dateofApply').value;
    const ageMemberInput = document.getElementById('ageMember');

    if (!apply) {
        ageMemberInput.value = '';
        return;
    }

    // d/m/Y (พ.ศ.)
    const applyArr = apply.split('/');
    if (applyArr.length !== 3) {
        ageMemberInput.value = '';
        return;
    }

    const applyYearBE = parseInt(applyArr[2], 10);
    if (isNaN(applyYearBE)) {
        ageMemberInput.value = '';
        return;
    }

    // ปีปัจจุบัน (พ.ศ.)
    const currentYearBE = new Date().getFullYear() + 543;

    const memberAge = currentYearBE - applyYearBE;
    ageMemberInput.value = memberAge >= 0 ? memberAge : '';
}

/* ================== EVENT ================== */

// โหลดหน้า → คำนวณทันที
document.addEventListener('DOMContentLoaded', calculateMemberAge);

// ถ้ามีการเปลี่ยนวันสมัคร (กรณีอนาคตแก้ไขได้)
document.getElementById('dateofApply').addEventListener('change', calculateMemberAge);
</script>


<!-- คำนวณอายุขณะสมัคร -->
<script>
function calculateAgeAtApply() {
    const dob = document.getElementById('dateOfBirth').value;
    const apply = document.getElementById('dateofApply').value;
    const ageInput = document.getElementById('ageofApply');

    if (!dob || !apply) {
        ageInput.value = '';
        return;
    }

    // รูปแบบ d/m/Y (พ.ศ.)
    const dobArr = dob.split('/');
    const applyArr = apply.split('/');

    if (dobArr.length !== 3 || applyArr.length !== 3) {
        ageInput.value = '';
        return;
    }

    const birthYear = parseInt(dobArr[2], 10);
    const applyYear = parseInt(applyArr[2], 10);

    if (isNaN(birthYear) || isNaN(applyYear)) {
        ageInput.value = '';
        return;
    }

    const age = applyYear - birthYear;
    ageInput.value = age >= 0 ? age : '';
}

/* ================== EVENT ================== */

// โหลดหน้า → คำนวณทันที
document.addEventListener('DOMContentLoaded', calculateAgeAtApply);

// พิมพ์วันเกิดเอง
document.getElementById('dateOfBirth').addEventListener('input', calculateAgeAtApply);

// เลือกจาก flatpickr
document.getElementById('dateOfBirth').addEventListener('change', calculateAgeAtApply);
</script>

<!-- วันเดือนปีเกิด -->
<script>
flatpickr("#dateOfBirth", {
    locale: "th",
    dateFormat: "d/m/Y",
    // allowInput: true,

    // จำกัดช่วงอายุ 18–49 ปี
    minDate: new Date((new Date().getFullYear() - 49) + 543, 0, 1),
    maxDate: new Date((new Date().getFullYear() - 18) + 543, 11, 31),

    onChange: function() {
        calculateAgeAtApply();
    }
});
</script>

<!-- วันเดือนปีสมัคร -->
<script>
let workingYearPicker = null;

function setupWorkingYearPicker() {
    const dobInput = document.getElementById('dateOfBirth');
    const workingInput = document.getElementById('workingYear');

    if (!dobInput || !workingInput) return;

    const dob = dobInput.value;
    if (!dob) return;

    // d/m/Y (พ.ศ.)
    const parts = dob.split('/');
    if (parts.length !== 3) return;

    const birthYearBE = parseInt(parts[2], 10);
    if (isNaN(birthYearBE)) return;



    const minDate = new Date(birthYearBE + 18, 0, 1); // 1 ม.ค.
    const maxDate = new Date(birthYearBE + 49, 11, 31); // 31 ธ.ค.

    // ถ้าเคย init แล้ว → update
    if (workingYearPicker) {
        workingYearPicker.set('minDate', minDate);
        workingYearPicker.set('maxDate', maxDate);
        return;
    }

    // init ครั้งแรก
    workingYearPicker = flatpickr("#workingYear", {
        locale: "th",
        dateFormat: "d/m/Y",
        // allowInput: true,
        minDate: minDate,
        maxDate: maxDate
    });
}

/* ================= EVENT ================= */

// โหลดหน้า
document.addEventListener('DOMContentLoaded', setupWorkingYearPicker);

// เปลี่ยนวันเกิด → อัปเดตช่วงปีทำงาน
document.getElementById('dateOfBirth').addEventListener('change', setupWorkingYearPicker);
document.getElementById('dateOfBirth').addEventListener('input', setupWorkingYearPicker);
</script>


<script>
let isFullNameDuplicate = false;
</script>





<script>
let debounceFullname = null;

const firstNameInput = document.getElementById('firstName');
const lastNameInput = document.getElementById('lastName');
const fullNameError = document.getElementById('fullNameError');

function checkFullNameDuplicate() {
    const firstName = firstNameInput.value.trim();
    const lastName = lastNameInput.value.trim();

    fullNameError.style.display = 'none';
    firstNameInput.style.borderColor = '#ccc';
    lastNameInput.style.borderColor = '#ccc';

    if (!firstName || !lastName) return;

    clearTimeout(debounceFullname);

    debounceFullname = setTimeout(() => {
        fetch(
                `/backend/function/member/check/check_fullname.php?firstName=${encodeURIComponent(firstName)}&lastName=${encodeURIComponent(lastName)}`
            )
            .then(res => res.json())
            .then(data => {
                if (data.exists) {
                    isFullNameDuplicate = true;
                    fullNameError.innerText = data.message;
                    fullNameError.style.display = 'block';
                    firstNameInput.style.borderColor = 'blue';
                    lastNameInput.style.borderColor = 'blue';
                } else {
                    isFullNameDuplicate = false;

                    fullNameError.style.display = 'none';
                    firstNameInput.style.borderColor = 'green';
                    lastNameInput.style.borderColor = 'green';
                }
            })
            .catch(() => console.error('เช็คชื่อ-นามสกุลไม่สำเร็จ'));
    }, 400);
}

firstNameInput.addEventListener('input', checkFullNameDuplicate);
lastNameInput.addEventListener('input', checkFullNameDuplicate);
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const status = document.getElementById('status');
    const terminatedAt = document.getElementById('terminatedAt');
    const deathAt = document.getElementById('deathAt');
    const terminatedError = document.getElementById('terminatedAtError');
    const deathAtError = document.getElementById('deathAtError');

    function toggleReadonly() {

        // reset
        terminatedAt.disabled = true;
        deathAt.disabled = true;

        terminatedError.style.display = 'none';
        deathAtError.style.display = 'none';

        terminatedAt.classList.remove('input-error');
        deathAt.classList.remove('input-error');

        if (status.value === 'ปกติ') {
            terminatedAt.value = '';
            deathAt.value = '';

        } else if (status.value === 'ลาออก' || status.value === 'ตัดออก') {
            terminatedAt.disabled = false;
            deathAt.value = '';

            if (!terminatedAt.value) {
                terminatedError.style.display = 'block';
                terminatedAt.classList.add('input-error');
            }

        } else if (status.value === 'เสียชีวิต') {
            deathAt.disabled = false;
            terminatedAt.value = '';

            // ✅ เช็คเฉพาะตอนยังว่าง
            if (!deathAt.value) {
                deathAtError.style.display = 'block';
                deathAt.classList.add('input-error');
            }

            if (deathAt.value !== '') {
                deathAtError.style.display = 'none';
                deathAt.classList.remove('input-error');
            }
        }
    }

    status.addEventListener('change', toggleReadonly);

    // เมื่อพิมพ์ → แค่ลบ error
    deathAt.addEventListener('input', function() {
        if (deathAt.value) {
            deathAtError.style.display = 'none';
            deathAt.classList.remove('input-error');
        }
    });

    terminatedAt.addEventListener('input', function() {
        if (terminatedAt.value) {
            terminatedError.style.display = 'none';
            terminatedAt.classList.remove('input-error');
        }
    });

    toggleReadonly();
});
</script>



<script>
document.getElementById('memberForm').addEventListener('submit', function(e) {

    const govType = document.getElementById('govType').value;
    const bodyIdInput = document.getElementById('bodyId');
    const bodyId = bodyIdInput.value.trim();

    // reset
    bodyIdInput.classList.remove('input-error');

    // 🔴 ถ้าเป็นสมาชิกนอกราชการ → ต้องมี bodyId
    if (govType === 'สมาชิกนอกราชการ') {
        if (bodyId === '' || Number(bodyId) <= 0) {
            e.preventDefault(); // ⛔ หยุด submit

            bodyIdInput.classList.add('input-error');
            bodyIdInput.focus();
            return;
        }
    }

    // ✅ ผ่านเงื่อนไข → submit ต่อ
});
</script>








<script>
document.addEventListener('DOMContentLoaded', function() {
    // const deathAtInput = document.getElementById('deathAt');
    // const statusSelect = document.getElementById('status');



    flatpickr("#deathAt", {
        locale: "th",
        dateFormat: "d/m/Y",
        allowInput: false,
        maxDate: "today",



        onReady(_, __, instance) {
            convertYearToBE(instance);
            syncStatus();
        },

        onMonthChange(_, __, instance) {
            convertYearToBE(instance);
        },

        onYearChange(_, __, instance) {
            convertYearToBE(instance);
        },

        onOpen(_, __, instance) {
            convertYearToBE(instance);
        },


        onChange(selectedDates, _, instance) {
            if (selectedDates.length) {
                const d = selectedDates[0];
                instance.input.value =
                    String(d.getDate()).padStart(2, '0') + '/' +
                    String(d.getMonth() + 1).padStart(2, '0') + '/' +
                    (d.getFullYear() + 543);

                // // ✅ ล้าง error ตรงนี้
                const deathAtError = document.getElementById('deathAtError');
                deathAtError.style.display = 'none';
                instance.input.classList.remove('input-error');
            }
            syncStatus();
        }
    });
});
</script>


<script>
flatpickr("#terminatedAt", {
    locale: "th",
    dateFormat: "d/m/Y",
    allowInput: false,
    // maxDate: "today",

    onReady: function(selectedDates, dateStr, instance) {
        convertYearToBE(instance);
    },

    onMonthChange: function(selectedDates, dateStr, instance) {
        convertYearToBE(instance);
    },

    onYearChange: function(selectedDates, dateStr, instance) {
        convertYearToBE(instance);
    },

    onChange: function(selectedDates, dateStr, instance) {
        if (selectedDates.length) {
            const d = selectedDates[0];
            instance.input.value =
                String(d.getDate()).padStart(2, '0') + '/' +
                String(d.getMonth() + 1).padStart(2, '0') + '/' +

                (d.getFullYear() + 543);

        }
    }
});

// แปลงปี ค.ศ. → พ.ศ. ในปฏิทิน
function convertYearToBE(instance) {
    const yearElements = instance.calendarContainer.querySelectorAll(
        ".flatpickr-current-month .cur-year"
    );

    yearElements.forEach(el => {
        const year = parseInt(el.value || el.textContent);
        if (year < 2500) {
            el.value = year + 543;
            el.textContent = year + 543;

        }
    });
}
</script>



<script>
document.addEventListener('DOMContentLoaded', function() {

    const terminatedInput = document.getElementById('terminatedAt');
    const statusSelect = document.getElementById('status');
    const form = statusSelect.closest('form');

    /* ===== แปลงปี ค.ศ. → พ.ศ. ใน dropdown ===== */
    function convertYearToBE(instance) {
        const yearInput = instance.calendarContainer.querySelector(
            ".flatpickr-current-month .cur-year"
        );
        if (!yearInput) return;

        const year = parseInt(yearInput.value || yearInput.textContent, 10);
        if (year < 2500) {
            // yearInput.value = year + 543;
            // yearInput.textContent = year + 543;
            yearInput.value = year + 543;
            yearInput.textContent = year + 543;
        }
    }

    /* ===== sync status ↔ terminatedAt ===== */
    // function syncTerminatedRule() {
    //     const status = statusSelect.value;

    //     if (['ลาออก', 'ตัดออก'].includes(status)) {
    //         terminatedInput.required = true;
    //     } else {
    //         terminatedInput.required = false;
    //         terminatedInput.value = '';
    //     }
    // }

    /* ===== flatpickr (เรียกครั้งเดียว!) ===== */
    flatpickr("#terminatedAt", {
        locale: "th",
        dateFormat: "d/m/Y",
        allowInput: false,

        onReady(_, __, instance) {
            convertYearToBE(instance);
        },
        onOpen(_, __, instance) {
            convertYearToBE(instance);
        },
        onMonthChange(_, __, instance) {
            convertYearToBE(instance);
        },
        onYearChange(_, __, instance) {
            convertYearToBE(instance);
        },

        // ⭐ สำคัญที่สุด
        onValueUpdate(_, __, instance) {
            convertYearToBE(instance);
        },

        onChange(selectedDates, _, instance) {
            if (selectedDates.length) {
                const d = selectedDates[0];

                instance.input.value =
                    String(d.getDate()).padStart(2, '0') + '/' +
                    String(d.getMonth() + 1).padStart(2, '0') + '/' +
                    (d.getFullYear() < 2400 ? d.getFullYear() + 543 : d.getFullYear());
            }
        }
    });


    /* ===== status เปลี่ยน ===== */
    statusSelect.addEventListener('change', syncTerminatedRule);



    // โหลดหน้า → sync ทันที
    syncTerminatedRule();
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    const form = document.getElementById('memberForm');
    const status = document.getElementById('status');
    const deathAt = document.getElementById('deathAt');
    const terminatedAt = document.getElementById('terminatedAt');

    form.addEventListener('submit', function(e) {

        /* ================= เสียชีวิต ================= */
        if (status.value === 'เสียชีวิต' && deathAt.value.trim() === '') {
            e.preventDefault();
            // alert('กรุณาระบุวันเสียชีวิต');
            // deathAt.focus();
            return false;
        }
        if ((status.value === 'ลาออก' || status.value === 'ตัดออก') && terminatedAt.value.trim() ===
            '') {
            e.preventDefault();
            // alert('กรุณาระบุวันเสียชีวิต');
            // deathAt.focus();
            return false;
        }


    });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const govTypeSelect = document.getElementById("govType");
    const advAllowanceInput = document.getElementById("advAllowance");

    function updateAdvAllowance() {
        if (govTypeSelect.value === "สมาชิกนอกราชการ") {
            // ✅ แก้ไขได้
            advAllowanceInput.readOnly = false;
        } else {
            // ❌ บังคับเป็น 100
            advAllowanceInput.value = 100.00;
            advAllowanceInput.readOnly = true;
        }
    }

    // โหลดหน้า + เปลี่ยนค่า
    updateAdvAllowance();
    govTypeSelect.addEventListener("change", updateAdvAllowance);
});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const govTypeSelect = document.getElementById("govType");
    const bodyIdInput = document.querySelector('input[name="bodyId"]');

    function toggleBodyIdRequired() {
        if (govTypeSelect.value === "สมาชิกนอกราชการ") {
            bodyIdInput.required = true;
        } else {
            bodyIdInput.required = false;
            bodyIdInput.style.borderColor = ""; // ⭐ เคลียร์แดง
            bodyIdError.innerText = ""; // ⭐ ลบ message
        }
    }
    // function toggleBodyId() {
    //     if (govType.value === 'สมาชิกนอกราชการ') {
    //         bodyId.disabled = false;
    //     } else {
    //         bodyId.value = '';
    //         bodyId.disabled = true;

    //         // ⭐ ต้องลบสีแดงด้วย
    //         bodyId.classList.remove('input-error');
    //         bodyId.style.borderColor = '#ccc';

    //         document.getElementById('bodyIdError').style.display = 'none';
    //     }
    // }

    toggleBodyIdRequired();
    govTypeSelect.addEventListener("change", toggleBodyIdRequired);
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const govType = document.getElementById('govType');
    const bodyId = document.getElementById('bodyId');

    function toggleBodyId() {
        if (govType.value === 'สมาชิกนอกราชการ') {
            bodyId.disabled = false; // ✅ เปิดให้พิมพ์
        } else {
            bodyId.value = ''; // ล้างค่า
            bodyId.disabled = true; // 🔒 ล็อกไม่ให้พิมพ์
        }
    }

    // เรียกตอนโหลดหน้า (สำคัญมาก)
    toggleBodyId();

    // เรียกตอนมีการเปลี่ยน govType
    govType.addEventListener('change', toggleBodyId);
});
</script>

<script>
let isBodyIdValid = false;
let isCheckingBodyId = false;
let debounceBodyId = null;

document.addEventListener('DOMContentLoaded', function() {
    const bodyIdInput = document.getElementById('bodyId');
    const bodyIdError = document.getElementById('bodyIdError');

    if (!bodyIdInput || !bodyIdError) return;

    function checkBodyId(bodyId) {
        isCheckingBodyId = true;
        isBodyIdValid = false;

        bodyIdError.style.display = 'none';
        bodyIdInput.style.borderColor = '#ccc';

        fetch(`/backend/function/member/check/check_bodyId.php?bodyId=${encodeURIComponent(bodyId)}`)
            .then(res => res.json())
            .then(data => {
                isCheckingBodyId = false;

                isCheckingBodyId = false;

                if (data.exists === false) {
                    isBodyIdValid = false;
                    bodyIdError.innerText = data.message;
                    bodyIdError.style.display = 'block';
                    bodyIdInput.style.borderColor = 'red';
                } else {
                    isBodyIdValid = true;
                    bodyIdError.style.display = 'none';
                    bodyIdInput.style.borderColor = 'green';
                }
            })
            .catch(err => {
                isCheckingBodyId = false;
                console.error(err);
            });
    }

    function handleBodyIdChange() {
        const bodyId = bodyIdInput.value.trim();

        clearTimeout(debounceBodyId);

        if (!bodyId) {
            isBodyIdValid = false;
            bodyIdError.style.display = 'none';
            bodyIdInput.style.borderColor = '#ccc';
            return;
        }

        debounceBodyId = setTimeout(() => {
            checkBodyId(bodyId);
        }, 400);
    }

    // ฟัง event ให้ครบ
    ['input', 'change', 'blur'].forEach(evt => {
        bodyIdInput.addEventListener(evt, handleBodyIdChange);
    });

    // ✅ ถ้ามีค่า bodyId ตั้งแต่โหลดหน้า → ตรวจทันที
    if (bodyIdInput.value.trim() !== '') {
        checkBodyId(bodyIdInput.value.trim());
    }
});
</script>

<script>
function validateForm() {
    const govType = document.getElementById('govType').value;
    const bodyIdInput = document.getElementById('bodyId');
    const bodyId = bodyIdInput.value.trim();

    if (govType === 'สมาชิกนอกราชการ') {

        if (bodyId === '') {
            // alert('❌ สมาชิกนอกราชการ ต้องระบุ "เริ่มเก็บตั้งแต่ศพที่"');
            bodyIdInput.focus();
            return false;
        }

        if (isCheckingBodyId) {
            // alert('⏳ กำลังตรวจสอบเลขศพ กรุณารอสักครู่');
            return false;
        }

        if (!isBodyIdValid) {
            // alert('❌ เลขศพนี้ไม่ถูกต้อง');
            bodyIdInput.focus();
            return false;
        }
    }

    const status = document.getElementById('status').value;
    const terminatedAt = document.getElementById('terminatedAt');
    const deathAt = document.getElementById('deathAt');

    // reset error
    document.getElementById('terminatedAtError').style.display = 'none';
    document.getElementById('deathAtError').style.display = 'none';
    terminatedAt.classList.remove('input-error');
    deathAt.classList.remove('input-error');

    // ถ้าเลือก "ลาออก" หรือ "ตัดออก" → ต้องมี terminatedAt
    if ((status === 'ลาออก' || status === 'ตัดออก') && !terminatedAt.value) {
        document.getElementById('terminatedAtError').style.display = 'block';
        terminatedAt.classList.add('input-error');

        terminatedAt.focus(); // ⭐ เด้งกลับช่องนี้
        terminatedAt.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        }); // ⭐ เลื่อนจอ

        return false;
    }

    // ถ้าเลือก "เสียชีวิต" → ต้องมี deathAt
    if (status === 'เสียชีวิต' && !deathAt.value) {
        document.getElementById('deathAtError').style.display = 'block';
        deathAt.classList.add('input-error');

        deathAt.focus(); // ⭐ เด้งกลับช่องนี้
        deathAt.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        }); // ⭐ เลื่อนจอ

        return false;
    }

    return true;
}
</script>




<!-- <script>
function validateForm() {
    const status = document.getElementById('status').value;
    const terminatedAt = document.getElementById('terminatedAt');
    const deathAt = document.getElementById('deathAt');

    // reset error
    document.getElementById('terminatedAtError').style.display = 'none';
    document.getElementById('deathAtError').style.display = 'none';
    terminatedAt.classList.remove('input-error');
    deathAt.classList.remove('input-error');

    // ถ้าเลือก "ลาออก" หรือ "ตัดออก" → ต้องมี terminatedAt
    if ((status === 'ลาออก' || status === 'ตัดออก') && !terminatedAt.value) {
        document.getElementById('terminatedAtError').style.display = 'block';
        terminatedAt.classList.add('input-error');

        terminatedAt.focus(); // ⭐ เด้งกลับช่องนี้
        terminatedAt.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        }); // ⭐ เลื่อนจอ

        return false;
    }

    // ถ้าเลือก "เสียชีวิต" → ต้องมี deathAt
    if (status === 'เสียชีวิต' && !deathAt.value) {
        document.getElementById('deathAtError').style.display = 'block';
        deathAt.classList.add('input-error');

        deathAt.focus(); // ⭐ เด้งกลับช่องนี้
        deathAt.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        }); // ⭐ เลื่อนจอ

        return false;
    }

    return true; // ผ่าน → submit ได้
}
</script> -->


</html>