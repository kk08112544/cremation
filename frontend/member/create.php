<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}



?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Member</title>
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
    /* 
    body {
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
        /* ⭐ จัดกึ่งกลาง */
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
    </style>
    </style>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Bundle JS (รวม Popper.js ด้วย) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
</head>

<body>
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    <?php require_once __DIR__ . '/../components/slidebar.php'; ?>
    <br>
    <br>
    <br>

    <div class="page-container">
        <form action="/backend/function/member/create/create.php" method="POST" enctype="multipart/form-data"
            onsubmit="return validateForm()">

            <div class="form-container">

                <h2>สร้างสมาชิก</h2>



                <div class="form-group row">
                    <div class="field">
                        <label for="titleSelect">คำนำหน้า</label>
                        <select id="titleSelect" onchange="toggleOtherTitle(this)" required>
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
                        <label for="idCard">เลขบัตรประชาชน</label>
                        <input type="text" id="idCard" name="idCard" placeholder="เลขบัตรประชาชน" maxlength='13'
                            required>
                        <small id="idCardError" style="color:red;display:none"></small>
                    </div>
                    <div class="field">
                        <label for="department">สังกัดหน่วยงาน</label>
                     

                        
                  
                        <select id="department" name="department" class="form-control" required>
                            <option value="">-- แผนก --</option>
                            <?php 
    include __DIR__ . '/../../backend/connection/conndb.php';

    $sql = "SELECT * FROM department";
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

                        <label for="memberCode">รหัสสมาชิก</label>
                        <input type="text" id="memberCode" name="memberCode" placeholder="รหัสสมาชิก" required>
                        <small id="memberIdError" style="color:red;display:none">
                            รหัสสมาชิกนี้ถูกใช้งานแล้ว
                        </small>

                    </div>
                    <div class="field">

                        <label for="dateOfBirth">วันเกิด</label>
                        <input type="text" id="dateOfBirth" name="dateOfBirth" placeholder="วันเกิด" readonly>

                    </div>

                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="dateofApply">วันที่สมัคร</label>
                        <input type="date" id="dateofApply" name="dateofApply" placeholder="วันที่สมัคร" readonly
                            onkeydown="return true;">

                    </div>
                    <div class="field">
                        <label for="ageofApply">อายุขณะสมัคร</label>
                        <input type="number" id="ageofApply" name="ageofApply" placeholder="อายุขณะสมัคร" readonly>
                    </div>

                </div>

                <div class="form-group row">
                    <div class="field">
                        <label for="ageMember">อายุของการเป็นสมาชิก</label>
                        <input type="number" id="ageMember" name="ageMember" value='0'
                            placeholder="อายุของการเป็นสมาชิก" readonly>
                    </div>

                    <div class="field">

                        <label for="workingYear">วันเดือนปีที่ทำงาน</label>
                        <input type="text" id="workingYear" name="workingYear" placeholder="วันเดือนปีที่ทำงาน"
                            required>


                    </div>
                </div>


                <div class="form-group">

                    <label for="address">ที่อยู่</label>
                    <input type="text" name="address" placeholder="ที่อยู่" required>


                </div>
                <div class="form-group row">
                    <div class="field">
                        <label for="telephone">เบอร์โทรศัพท์บ้าน</label>
                        <input type="text" id="telephone" name="telephone" maxlength="9" inputmode="numeric"
                            pattern="[0-9]{9}" placeholder="เบอร์โทรศัพท์บ้าน" required>
                        <small id="telephoneError" style="color:red;display:none"></small>
                    </div>
                    <div class="field">
                        <label for="mobilephone">เบอร์โทรศัพท์มือถือ</label>
                        <input type="text" id="mobilephone" name="mobilephone" maxlength="10" inputmode="numeric"
                            pattern="[0-9]{10}" placeholder="เบอร์โทรศัพท์มือถือ" required>
                        <small id="mobilephoneError" style="color:red;display:none"></small>

                    </div>
                </div>

                <div class="form-group row">
                    <div class="field">

                        <label for="govType">ประเภทสมาชิก</label>
                        <select name="govType" id="govType" required>
                            <option value="">-- ประเภทสมาชิก --</option>
                            <option value="ข้าราชการ">ข้าราชการ</option>
                            <option value="ลุูกจ้างประจำ">ลุูกจ้างประจำ</option>
                            <option value="พนักงานราชการ">พนักงานราชการ</option>
                            <option value="ข้าราชการบำนาญ">ข้าราชการบำนาญ</option>
                            <option value="ลูกจ้างบำเหน็จรายเดือน">ลูกจ้างบำเหน็จรายเดือน</option>
                            <option value="สมาชิกนอกราชการ">สมาชิกนอกราชการ</option>
                        </select>
                    </div>
                    <div class="field">

                        <label for="depositType">ประเภทการเรียกเก็บ</label>

                        <select name="depositType" id='depositType' required>

                            <option value="">-- ประเภทการเรียกเก็บ --</option>
                            <?php 
                               include __DIR__ . '/../../backend/connection/conndb.php';

                               $sql = "SELECT * FROM depositType";

                                 $stmt = sqlsrv_query($conn, $sql);

    if ($stmt) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            ?>
                            <option value="<?= htmlspecialchars($row['id'])?>">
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
                        <input type="number" name="bodyId" id="bodyId" placeholder="เริ่มเก็บตั้งแต่ศพที่">
                        <small id="bodyIdError" style="color:red;display:none"></small>

                    </div>
                    <div class="field">
                        <label for="huswife">สามีภรรยา</label>
                        <input type="text" name="huswife" placeholder="สามีภรรยา">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="field">
                        <label for="sex">เพศ</label>
                        <select name="sex" id='sex' required>
                            <option value="">-- เพศ --</option>
                            <option value="male">ชาย</option>
                            <option value="female">หญิง</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="mark">หมายเหตุ</label>
                        <input type="text" name="mark" placeholder="หมายเหตุ">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="field">
                        <label for="appFee">เงินค่าสมัคร</label>
                        <input type="number" name="appFee" value='10.00' placeholder="เงินค่าสมัคร" readonly>
                    </div>

                    <div class="field">
                        <label for="advAllowance">เงินสงเคราะห์ล่วงหน้า</label>
                        <input type="number" name="advAllowance" id="advAllowance" value='100.00'
                            placeholder="เงินสงเคราะห์ล่วงหน้า" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>อัปโหลดเอกสาร (PDF, max 2MB)</label>
                    <input type="file" name="file" accept="application/pdf">
                </div>



            </div>
            <div class="form-container">

                <div class="page-header">
                    <h2 class="page-title" style='text-align:center'>ผู้รับเงินสงเคราะห์
                    </h2>
                    <div class="header-action">
                        <button type="button" id="btnAddGiver" class="btn-add" onclick="openGiverModal()">+
                            เพิ่มผู้รับเงินสงเคราะห์</a>
                    </div>
                </div>

                <div class="form-section" id="giverList">

                </div>
                <!-- <button type="reset" class="btn-cancel">ล้างข้อมูล</button>
  <button type="submit" class="btn-submit">เพิ่มสมาชิก</button> -->
                <div style="display:flex; gap:10px; margin-top:20px;">
                    <button type="reset" class="btn-cancel">ล้างข้อมูล</button>
                    <button type="submit" class="btn-submit">บันทึก</button>
                </div>
            </div>
        </form>

    </div>
    <!-- Giver Modal -->
    <div id="giverModal" class="modal"
        style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;">
        <div class="modal-content">
            <h3 style="text-align:center;margin-bottom:15px;">เพิ่มหรือแก้ไขผู้รับเงินสงเคราะห์</h3>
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
                <button type="button" class="btn-submit" onclick="addGiver()">เพิ่ม หรือแก้ไข</button>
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
                 <strong id="deleteIndexText"></strong> ?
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
let isMemberIdDuplicate = false;
let isIdCardDuplicate = false;
let isTelephoneDuplicate = false;
let isMobilePhoneDuplicate = false;
let isFullNameDuplicate = false;
let isBodyIdValid = false; // ❗ global จริง
</script>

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


// function clearGiverForm() {
//     document.getElementById('title').value = '';
//     document.getElementById('firstName').value = '';
//     document.getElementById('lastName').value = '';
//     document.getElementById('relation').value = '';
// }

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

    if (!firstName || !lastName || !relation) {
        alert('กรุณากรอกข้อมูลให้ครบ');
        return;
    }

    // ✏️ แก้ไข
    if (editTarget) {
        editTarget.querySelector('.giver-info').innerHTML =
            renderGiverInfo(editTarget.dataset.index, title, firstName, lastName, relation);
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
function renderGiverInfo(index, title, firstName, lastName, relation) {
    return `
        <strong>${index}. ${title} ${firstName} ${lastName}</strong>
        <span>ความสัมพันธ์: ${relation}</span>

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
        const title = info.querySelector('input[name="giverTitle[]"]').value;
        const firstName = info.querySelector('input[name="giverFirstName[]"]').value;
        const lastName = info.querySelector('input[name="giverLastName[]"]').value;
        const relation = info.querySelector('input[name="giverRelation[]"]').value;

        card.dataset.index = index + 1;
        info.innerHTML = renderGiverInfo(index + 1, title, firstName, lastName, relation);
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
<script>
const dateInput = document.getElementById('dateOfBirth');
// const yearInput = document.getElementById('yearofBirth');
const ageInput = document.getElementById('ageofApply');


dateInput.addEventListener('change', function() {
    if (this.value) {
        const date = new Date(this.value);
        const buddhistYear = date.getFullYear(); // แปลงเป็น พ.ศ.
        yearInput.value = buddhistYear;
    } else {
        yearInput.value = '';
    }
});




let dateApplyInput;
let ageMemberInput;

window.addEventListener('DOMContentLoaded', () => {
    dateApplyInput = document.getElementById('dateofApply');
    ageMemberInput = document.getElementById('ageMember');

    if (!dateApplyInput || !ageMemberInput) return;

    // ===== ตัวอย่างวันที่สมัคร (พ.ศ.) =====

    const today = new Date();
    const yyyy = today.getFullYear() + 543; // แปลงเป็น พ.ศ.
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');

    // ตั้งค่า dateofApply (ค.ศ.)
    dateApplyInput.value = `${yyyy}-${mm}-${dd}`;




    // คำนวณอายุสมาชิกทันที
    updateAgeMember();

    // เผื่ออนาคตเปลี่ยนวันสมัคร
    dateApplyInput.addEventListener('change', updateAgeMember);
});

function updateAgeMember() {
    if (!dateApplyInput.value) {
        ageMemberInput.value = 0;
        return;
    }

    const applyDate = new Date(dateApplyInput.value + 'T00:00:00');
    const today = new Date();

    let years = (today.getFullYear() + 543) - applyDate.getFullYear();

    const anniversaryThisYear = new Date(
        today.getFullYear(),
        applyDate.getMonth(),
        applyDate.getDate()
    );

    // ยังไม่ถึงวันครบรอบปีนี้ → ลบ 1 ปี
    if (today < anniversaryThisYear) {
        years--;
    }

    ageMemberInput.value = years >= 0 ? years : 0;
}

const today = new Date();
const minYear = (today.getFullYear() - 49) + 543; // อายุ 59
const maxYear = (today.getFullYear() - 18) + 543; // อายุ 18

const fp = flatpickr("#dateOfBirth", {
    locale: "th",
    dateFormat: "Y-m-d", // ค่าจริง (ค.ศ.)
    altInput: true,
    altFormat: "d/m/Y", // ที่ผู้ใช้พิมพ์
    // allowInput: true,
    minDate: new Date(minYear, 0, 1),
    maxDate: new Date(maxYear, 11, 31),

    onReady(selectedDates, dateStr, instance) {
        // ⭐ เปิดปฏิทินที่ปีล่าสุด แต่ไม่ใส่ค่าใน input
        instance.jumpToDate(new Date(maxYear, 11, 31));

        instance.altInput.addEventListener("input", function() {
            syncFromAltInput(this.value, instance);
        });
    },

    onChange() {
        calculateAgeAtApply(); // ⭐ สำคัญมาก
    }
});
const birthInput = document.getElementById('dateOfBirth');
const applyInput = document.getElementById('dateofApply');
const ageApplyInput = document.getElementById('ageofApply');

function calculateAgeAtApply() {
    if (!birthInput.value || !applyInput.value) {
        ageApplyInput.value = '';
        return;
    }

    const birthDate = new Date(birthInput.value + 'T00:00:00');
    const applyDate = new Date(applyInput.value + 'T00:00:00');

    let age = applyDate.getFullYear() - birthDate.getFullYear();

    const birthdayInApplyYear = new Date(
        applyDate.getFullYear(),
        birthDate.getMonth(),
        birthDate.getDate()
    );

    if (applyDate < birthdayInApplyYear) age--;

    ageApplyInput.value = age >= 0 ? age : 0;
}
</script>
<script>
// อายุ 18 ปี → เลือกได้ถึง 31 ธ.ค. ของปีนั้น
const maxDate = new Date(currentYear - 18, 11, 31);

// อายุ 49 ปี → เลือกได้ตั้งแต่ 1 ม.ค. ของปีนั้น
const minDate = new Date(currentYear - 49, 0, 1);

const fp = flatpickr("#dateOfBirth", {
    locale: "th",
    dateFormat: "Y-m-d", // ค่าจริง (ค.ศ.) ส่ง backend
    altInput: true,
    altFormat: "d/m/Y", // ที่ผู้ใช้พิมพ์
    allowInput: true,
    minDate: minDate, // ⭐ เพิ่ม
    maxDate: maxDate, // ⭐ เพิ่ม

    onReady(selectedDates, dateStr, instance) {
        convertAltToBE(instance);

        instance.altInput.addEventListener("input", function() {
            syncFromAltInputBE(this.value, instance);
        });
    },

    onChange(selectedDates, dateStr, instance) {
        convertAltToBE(instance);
    }

    onReady(_, __, instance) {
        // รองรับ "พิมพ์เอง"
        instance.altInput.addEventListener("input", () => {
            syncFromAltInput(instance);
        });
    },

    onChange() {
        calculateAgeAtApply();
    }
});

function convertAltToBE(instance) {
    if (!instance.altInput || !instance.selectedDates.length) return;

    const date = instance.selectedDates[0];
    const beYear = date.getFullYear() + 543;

    instance.altInput.value = instance.altInput.value.replace(
        /\d{4}$/,
        beYear
    );
}

function syncFromAltInputBE(value, instance) {
    const match = value.match(/(\d{1,2})[\/\- ](\d{1,2})[\/\- ](\d{4})/);
    if (!match) return;

    const d = parseInt(match[1], 10);
    const m = parseInt(match[2], 10) - 1;
    const yBE = parseInt(match[3], 10);

    const yAD = yBE - 543;

    instance.setDate(new Date(yAD, m, d), true);

    calculateAgeAtApply();
}

function calculateAgeAtApply() {
    if (!birthInput.value || !applyInput.value) {
        ageApplyInput.value = '';
        return;
    }

    const birthDate = new Date(birthInput.value + 'T00:00:00');
    const applyDate = new Date(applyInput.value + 'T00:00:00');

    let age = applyDate.getFullYear() - birthDate.getFullYear();

    const birthdayThisYear = new Date(
        applyDate.getFullYear(),
        birthDate.getMonth(),
        birthDate.getDate()
    );

    if (applyDate < birthdayThisYear) age--;

    ageApplyInput.value = age >= 0 ? age : 0;
}

document.addEventListener("DOMContentLoaded", () => {
    const today = new Date();
    const yyyy = today.getFullYear(); // ❌ ไม่ +543
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');

    document.getElementById('dateofApply').value = `${yyyy}-${mm}-${dd}`;
});
</script>
<script>
const dateApplyInput = document.getElementById('dateofApply');
const ageMemberInput = document.getElementById('ageMember');

function updateAgeMember() {
    if (!dateApplyInput.value) return;

    const applyDate = new Date(dateApplyInput.value);
    const today = new Date();

    let years = today.getFullYear() - applyDate.getFullYear();

    const anniversaryThisYear = new Date(
        today.getFullYear(),
        applyDate.getMonth(),
        applyDate.getDate()
    );

    if (today < anniversaryThisYear) {
        years--;
    }

    ageMemberInput.value = years >= 0 ? years : 0;
}

// โหลดหน้ามาให้คำนวณทันที
document.addEventListener('DOMContentLoaded', updateAgeMember);
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {

    let workingYearPicker = null;
    const birthInput = document.getElementById("dateOfBirth");

    if (!birthInput) return;

    birthInput.addEventListener("change", function() {
        if (!this.value) return;

        const birthDate = new Date(this.value + "T00:00:00");
        const birthYear = birthDate.getFullYear();

        const minDate = new Date(birthYear + 18, 0, 1);
        const maxDate = new Date(birthYear + 49, 11, 31);

        const today = new Date();

        // ⭐ เลือก defaultDate
        const defaultDate =
            today < maxDate ?
            today // ถ้าวันนี้ยังไม่เกิน maxDate → ใช้วันนี้
            :
            maxDate; // ถ้าเกินแล้ว → ใช้ maxDate

        if (workingYearPicker) {
            workingYearPicker.destroy();
        }

        workingYearPicker = flatpickr("#workingYear", {
            locale: "th",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "d/m/Y",
            // allowInput: true,
            clickOpens: true, // ⭐ เพิ่มความชัวร์
            minDate,
            maxDate,
            // defaultDate: defaultDate  // ⭐ เปิดปฏิทินที่ปีสูงสุดก่อน
        });


    });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const govTypeSelect = document.getElementById("govType");
    // const bodyIdInput = document.querySelector('input[name="bodyId"]');
    const bodyIdInput = document.getElementById("bodyId");
    function toggleBodyIdRequired() {
        if (govTypeSelect.value === "สมาชิกนอกราชการ") {
            bodyIdInput.required = true;
        } else {
            bodyIdInput.required = false;
               bodyIdInput.style.borderColor = ""; // ⭐ เคลียร์แดง
               bodyIdError.innerText = "";     // ⭐ ลบ message
        }
    }

    toggleBodyIdRequired();
    govTypeSelect.addEventListener("change", toggleBodyIdRequired);
});
</script>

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
<script>
const memberIdInput = document.getElementById('memberCode');
const memberIdError = document.getElementById('memberIdError');

let debounceTimer = null;

memberIdInput.addEventListener('input', function() {
    const memberCode = this.value.trim();

    memberIdError.style.display = 'none';
    this.style.borderColor = '#ccc';

    if (!memberCode) return;

    clearTimeout(debounceTimer);

    debounceTimer = setTimeout(() => {
        fetch(
                `/backend/function/member/check/check_member_id.php?memberCode=${encodeURIComponent(memberCode)}`
            )
            .then(res => res.json())
            .then(data => {

                if (data.exists) {
                    isMemberIdDuplicate = true;

                    memberIdError.style.display = 'block';
                    memberIdError.innerText =
                        `รหัสซ้ำ ระบบเสนอรหัสใหม่: ${data.nextMemberId}`;
                    memberIdInput.style.borderColor = 'red';
                } else {
                    isMemberIdDuplicate = false;
                    memberIdError.style.display = 'none';
                    memberIdInput.style.borderColor = 'green';
                }

            })
            .catch(() => {
                console.error('เช็ค memberId ไม่สำเร็จ');
            });
    }, 400);
});
</script>
<script>
let isCheckingBodyId = false;
let debounceBodyId = null;

document.addEventListener('DOMContentLoaded', function() {
    const bodyIdInput = document.getElementById('bodyId');
    const bodyIdError = document.getElementById('bodyIdError');

    if (!bodyIdInput || !bodyIdError) {
        console.log('❌ ไม่พบ bodyIdInput หรือ bodyIdError');
        return;
    }

    bodyIdInput.addEventListener('input', function() {
        const bodyId = this.value.trim();

        isBodyIdValid = false;
        isCheckingBodyId = true;

        bodyIdError.style.display = 'none';
        this.style.borderColor = '#ccc';

        if (!bodyId) {
            isCheckingBodyId = false;
            return;
        }

        clearTimeout(debounceBodyId);

        debounceBodyId = setTimeout(() => {
            fetch(
                    `/backend/function/member/check/check_bodyId.php?bodyId=${encodeURIComponent(bodyId)}`
                )
                .then(res => res.json())
                .then(data => {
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
                .catch(err => console.error(err));
        }, 400);
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const bodyIdInput = document.getElementById("bodyId");
    const bodyIdError = document.getElementById("bodyIdError");

    // เคลียร์กรอบแดงตอนเริ่ม
    bodyIdInput.style.borderColor = "";
    bodyIdInput.classList.remove("input-error");

    // ซ่อน error
    if (bodyIdError) {
        bodyIdError.style.display = "none";
    }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const idCardInput = document.getElementById('idCard');
    const idCardError = document.getElementById('idCardError');

    if (!idCardInput) return;

    let debounceIdCard = null;

    idCardInput.addEventListener('input', () => {
        const idCard = idCardInput.value.trim();

        idCardError.style.display = 'none';
        idCardInput.style.borderColor = '#ccc';

        if (idCard.length < 13) return;

        clearTimeout(debounceIdCard);

        debounceIdCard = setTimeout(() => {
            fetch(
                    `/backend/function/member/check/check_idCard.php?idCard=${encodeURIComponent(idCard)}`
                )
                .then(res => res.json())
                .then(data => {
                    // if (data.exists) {
                    //     idCardError.innerText = data.message;
                    //     idCardError.style.display = 'block';
                    //     idCardInput.style.borderColor = 'red';
                    // } else {
                    //     idCardInput.style.borderColor = 'green';
                    // }
                    if (data.exists) {
                        isIdCardDuplicate = true;

                        idCardError.innerText = data.message;
                        idCardError.style.display = 'block';
                        idCardInput.style.borderColor = 'red';
                    } else {
                        isIdCardDuplicate = false;
                        idCardInput.style.borderColor = 'green';
                    }

                });
        }, 400);
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const telephoneInput = document.getElementById('telephone');
    const telephoneError = document.getElementById('telephoneError');

    if (!telephoneInput) return;

    let debounceTelephone = null;

    telephoneInput.addEventListener('input', () => {
        const telephone = telephoneInput.value.trim();

        telephoneError.style.display = 'none';
        telephoneInput.style.borderColor = '#ccc';

        // if (telephone.length < 9) return;


        clearTimeout(debounceTelephone);

        debounceTelephone = setTimeout(() => {
            fetch(
                    `/backend/function/member/check/check_phoneNumber.php?telephone=${encodeURIComponent(telephone)}`
                )
                .then(res => res.json())
                .then(data => {
                    // if (data.exists) {
                    //     idCardError.innerText = data.message;
                    //     idCardError.style.display = 'block';
                    //     idCardInput.style.borderColor = 'red';
                    // } else {
                    //     idCardInput.style.borderColor = 'green';
                    // }
                    if (data.exists) {
                        isTelephoneDuplicate = true;

                        telephoneError.innerText = data.message;
                        telephoneError.style.display = 'block';
                        telephoneInput.style.borderColor = 'red';
                    } else {
                        isTelephoneDuplicate = false;
                        telephoneInput.style.borderColor = 'green';
                    }

                });
        }, 400);
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const mobilephoneInput = document.getElementById('mobilephone');
    const mobilephoneError = document.getElementById('mobilephoneError');

    if (!mobilephoneInput) return;

    let debounceMobilePhone = null;

    mobilephoneInput.addEventListener('input', () => {
        const mobilephone = mobilephoneInput.value.trim();

        mobilephoneError.style.display = 'none';
        mobilephoneInput.style.borderColor = '#ccc';

        if (mobilephone.length < 9) return;


        clearTimeout(debounceMobilePhone);

        debounceMobilePhone = setTimeout(() => {
            fetch(
                    `/backend/function/member/check/check_mobilePhone.php?mobilephone=${encodeURIComponent(mobilephone)}`
                )
                .then(res => res.json())
                .then(data => {
                    // if (data.exists) {
                    //     idCardError.innerText = data.message;
                    //     idCardError.style.display = 'block';
                    //     idCardInput.style.borderColor = 'red';
                    // } else {
                    //     idCardInput.style.borderColor = 'green';
                    // }
                    if (data.exists) {
                        isMobilePhoneDuplicate = true;

                        mobilephoneError.innerText = data.message;
                        mobilephoneError.style.display = 'block';
                        mobilephoneInput.style.borderColor = 'red';
                    } else {
                        isMobilePhoneDuplicate = false;
                        mobilephoneInput.style.borderColor = 'green';
                    }

                });
        }, 400);
    });
});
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
document.addEventListener("DOMContentLoaded", () => {
    const govTypeSelect = document.getElementById("govType");
    const bodyIdInput = document.getElementById("bodyId");

    function toggleBodyId() {
        if (govTypeSelect.value === "สมาชิกนอกราชการ") {
            bodyIdInput.readOnly = false; // ✏️ แก้ไขได้
            bodyIdInput.required = true; // ต้องกรอก
            bodyIdInput.value = ""; // เผื่อเคยถูกล็อกไว้
        } else {
            bodyIdInput.readOnly = true; // 🔒 อ่านอย่างเดียว
            bodyIdInput.required = false; // ไม่บังคับ
            bodyIdInput.value = ""; // ล้างค่า (กันส่งค่าผิด)
        }
    }

    // โหลดหน้าครั้งแรก
    toggleBodyId();

    // เปลี่ยนประเภทสมาชิก
    govTypeSelect.addEventListener("change", toggleBodyId);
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
function validateForm() {

    const govType = document.getElementById('govType').value;
    const bodyIdInput = document.querySelector('input[name="bodyId"]');
    const bodyId = bodyIdInput.value.trim();


    if (govType === 'สมาชิกนอกราชการ') {
        if (bodyId === '') {
            alert('❌ สมาชิกนอกราชการ ต้องระบุ "เริ่มเก็บตั้งแต่ศพที่"');
            bodyIdInput.focus();
            return false;
        }
        if (isCheckingBodyId) {
            // alert('⏳ กำลังตรวจสอบเลขศพ กรุณารอสักครู่');
            return false;
        }

        if (!isBodyIdValid) {
            document.getElementById('bodyId').focus();
            return false;
        }

    }

    if (isMemberIdDuplicate) {
        document.getElementById('memberCode').focus();
        return false;
    }

    if (isIdCardDuplicate) {
        document.getElementById('idCard').focus();
        return false;
    }

    if (isTelephoneDuplicate) {
        document.getElementById('telephone').focus();
        return false;
    }

    if (isMobilePhoneDuplicate) {
        document.getElementById('mobilephone').focus();
        return false;
    }





    return true;
}
</script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#department').select2({
        placeholder: "-- แผนก --",
        width: '100%',
        minimumResultsForSearch: 0 // บังคับให้มีช่องพิมพ์
    });
});
</script>



</html>