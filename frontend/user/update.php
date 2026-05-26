<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}else if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'MainAdmin'){
    header("Location: /frontend/dashboard/dashboard.php");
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
   *
FROM users 
WHERE id = ?

";

$stmt = sqlsrv_query($conn, $sql, [$id]);
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$user = null;
$givers = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    if (!$user) {
        $user = $row;
    }

 
}


?>
<?php
$defaultTitles = ['นาย', 'นางสาว', 'นาง'];
$isOtherTitle = !in_array($user['title'], $defaultTitles);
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
<link rel="stylesheet"
 href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">

<script
 src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js">
</script>

 <style>
    .page-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        /* h2 อยู่ตรงกลาง */
        margin: 20px;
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
    top: 64px;                /* ติดใต้ navbar */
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
    padding-top: 64px;   /* ความสูง navbar */
}
.form-container {
  
     background: #fff;
    padding: 40px;
    width: 100%;
    max-width: 900px;
    margin: 40px auto;          /* เว้นระยะบน–ล่าง + จัดกลาง */
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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

/* .field label {
    display: block;
    margin-bottom: 8px;   
    font-weight: 600;
    font-size: 14px;
    color: #333;
} */
.form-group label {
    display: block;
    margin-bottom: 8px;   /* ระยะห่าง label → input */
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

.form-group select {
   width: 100%;
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;

}

.page-container {   
    padding: 0px; 
    width: 100%;
    max-width: 900px;
}

.form-section {
    margin-top: 20px;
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

    .btn-add:hover {
        background: #218838;
    }

    .btn-edit {
        background: #007bff;

    }

    .btn-del {
        background:#fd7e14;
        color: #fff;
        padding: 6px 10px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
    }

   
        .btn-cancel {
      background: #dc3545;   /* Bootstrap Red */
    color: #fff;
        padding: 12px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: background 0.3s;
    }


    .btn-delete {
        color: #dc3545;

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


  
   <div class="form-container">
    <h2>แก้ไขผู้ใช้</h2>
 <form action="/backend/function/user/update/update.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
    <input type="hidden" name="id" value="<?= $id ?>">



<div class="form-group row">

    <div class="field">
        <label for="title_select">คำนำหน้า</label>
<select name="title_select" id="title_select" onchange="toggleOtherTitle(this)">
    <option value="">-- เลือกคำนำหน้า --</option>
    <option value="นาย" <?= $user['title']=='นาย'?'selected':'' ?>>นาย</option>
    <option value="นางสาว" <?= $user['title']=='นางสาว'?'selected':'' ?>>นางสาว</option>
    <option value="นาง" <?= $user['title']=='นาง'?'selected':'' ?>>นาง</option>
    <option value="other" <?= $isOtherTitle ? 'selected' : '' ?>>อื่นๆ</option>
</select>
 </div>
 <input type="hidden" name="title" id="title">
<div class="field"
     id="otherTitleBox"
     style="<?= $isOtherTitle ? 'display:block;' : 'display:none;' ?>">

    <label for="title_other">ระบุคำนำหน้า</label>
    <input type="text"
           name="title_other"
           id="title_other"
           value="<?= $isOtherTitle ? htmlspecialchars($user['title']) : '' ?>"
           placeholder="กรอกคำนำหน้า">
</div>
</div>
         <div class="form-group row">

    <div class="field">
        <label for="firstName">ชื่อ</label>
            <input type="text" id="firstName" name="firstName" value="<?= htmlspecialchars($user['firstName']) ?>" placeholder="ชื่อ" required>
        </div>

        
    <div class="field">
        <label for="lastName">นามสกุล</label>
            <input type="text" id="lastName" name="lastName" value="<?= htmlspecialchars($user['lastName']) ?>" placeholder="นามสกุล" required>
        </div>
</div>
 <small id="fullNameError" style="color:blue;display:none"></small>

 <div class="form-group row">

    <div class="field">
        <label for="idCard">เลขบัตรประชาชน</label>
            <input type="text" id="idCard" name="idCard" value="<?= htmlspecialchars($user['idCard']) ?>" placeholder="เลขบัตรประชาชน" maxlength='13' readonly>
           
        </div>

         <div class="field">
             <label for="phoneNumber">เบอร์โทรศัพท์มือถือ</label>
            <input type="text" id="phoneNumber" name="phoneNumber" value="<?= htmlspecialchars($user['phoneNumber']) ?>" placeholder="เบอร์โทรศัพท์มือถือ" readonly>
             
        </div>
</div>
<div class="form-group row">

    <div class="field">
        
            <label for="dateOfBirth">วันเดือนปีเกิด</label>
<input type="text" id="dateOfBirth" name="dateOfBirth"  value="<?=
           $user['dateOfBirth']
           ? (
               $user['dateOfBirth'] instanceof DateTime
                   ? $user['dateOfBirth']->modify('+543 years')->format('d/m/Y')
                   : date('d/m/Y', strtotime($user['dateOfBirth'] . ' +543 years'))
           )
           : ''
       ?>" placeholder="วันเกิด" readonly>
     </div>
     
    
 <div class="field">
            
              <label for="sex">เพศ</label>
            <select name="sex" id='sex' required>
                <option value="">-- เพศ --</option>
                  <option value="male" <?= $user['sex']=='male'?'selected':'' ?>>ชาย</option>
                    <option value="female" <?= $user['sex']=='female'?'selected':'' ?>>หญิง</option>
            </select>
        </div>
    
</div>
 <div class="form-group row">

    <div class="field">
        <label for="govType">ประเภทสมาชิก</label>
            <select name="govType" required>
                <option value="">-- ประเภทสมาชิก --</option>
                  <option value="ข้าราชการ" <?= $user['govType']=='ข้าราชการ'?'selected':'' ?>>ข้าราชการ</option>
                    <option value="ลูกจ้างประจำ" <?= $user['govType']=='ลูกจ้างประจำ'?'selected':'' ?>>ลูกจ้างประจำ</option>
                    <option value="พนักงานราชการ" <?= $user['govType']=='พนักงานราชการ'?'selected':'' ?>>พนักงานราชการ</option>
                 <option value="ลูกจ้างบำเหน็จรายเดือน" <?= $user['govType']=='ลูกจ้างบำเหน็จรายเดือน'?'selected':'' ?>>ลูกจ้างบำเหน็จรายเดือน</option>
            </select>
        </div>

         <div class="field">
             <label for="phoneOffice">เบอร์โต๊ะทำงาน</label>
            <input type="text" name="phoneOffice" placeholder="เบอร์โต๊ะทำงาน" value="<?= htmlspecialchars($user['phoneOffice']) ?>" maxlength='20' required>
        </div>
</div>
        <button type="submit" class="btn-submit">แก้ไขผู้ใช้</button>
    </form>

   
</div>
 <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>


<script>
function toggleOtherTitle(select) {
    const otherBox = document.getElementById("otherTitleBox");
    const otherInput = document.getElementById("other_title");

    if (select.value === "other") {
        otherBox.style.display = "block";
        otherInput.required = true;
    } else {
        otherBox.style.display = "none";
        otherInput.value = "";
        otherInput.required = false;
    }
}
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
    minDate: new Date((new Date().getFullYear() - 59)+543, 0, 1),
    maxDate: new Date((new Date().getFullYear() - 18)+543, 11, 31),

    onChange: function () {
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
    const maxDate = new Date(birthYearBE + 59, 11, 31); // 31 ธ.ค.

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
function toggleOtherTitle(select) {
    const otherBox = document.getElementById('otherTitleBox');
    if (select.value === 'other') {
        otherBox.style.display = 'block';
    } else {
        otherBox.style.display = 'none';
    }
}
</script>
<script>
function toggleOtherTitle(select) {
    const otherBox = document.getElementById('otherTitleBox');
    const titleHidden = document.getElementById('title');
    const otherInput = document.getElementById('title_other');

    if (select.value === 'other') {
        otherBox.style.display = 'block';
        titleHidden.value = otherInput.value;
    } else {
        otherBox.style.display = 'none';
        titleHidden.value = select.value;
    }
}

// อัปเดตค่าทันทีเมื่อพิมพ์
document.getElementById('title_other')?.addEventListener('input', function () {
    document.getElementById('title').value = this.value;
});

// ตั้งค่าเริ่มต้นตอนโหลดหน้า
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('title_select');
    toggleOtherTitle(select);
});
</script>
<script>
let isFullNameDuplicate = false;
</script>


<script>

let debounceFullname = null;

const firstNameInput = document.getElementById('firstName');
const lastNameInput  = document.getElementById('lastName');
const fullNameError  = document.getElementById('fullNameError');

function checkFullNameDuplicate() {
    const firstName = firstNameInput.value.trim();
    const lastName  = lastNameInput.value.trim();

    fullNameError.style.display = 'none';
    firstNameInput.style.borderColor = '#ccc';
    lastNameInput.style.borderColor  = '#ccc';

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
                lastNameInput.style.borderColor  = 'blue';
            } else {
                isFullNameDuplicate = false;

                fullNameError.style.display = 'none';
                firstNameInput.style.borderColor = 'green';
                lastNameInput.style.borderColor  = 'green';
            }
        })
        .catch(() => console.error('เช็คชื่อ-นามสกุลไม่สำเร็จ'));
    }, 400);
}

firstNameInput.addEventListener('input', checkFullNameDuplicate);
lastNameInput.addEventListener('input', checkFullNameDuplicate);
</script>
<!-- <script>
function validateForm(){



   

    if (isIdCardDuplicate) {
        // alert('❌ เลขบัตรประชาชนซ้ำ ไม่สามารถบันทึกข้อมูลได้');
        document.getElementById('idCard').focus();
        return false; // ❌ block submit
    }

    if (isPhoneNumberDuplicate) {
        // alert('❌ เลขบัตรประชาชนซ้ำ ไม่สามารถบันทึกข้อมูลได้');
        document.getElementById('phoneNumber').focus();
        return false; // ❌ block submit
    }

  

    return true; // ✅ ผ่านทั้งหมด → submit ได้
}
</script> -->
</html>