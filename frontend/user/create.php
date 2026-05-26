<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}else if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'MainAdmin'){
    header("Location: /frontend/dashboard/dashboard.php");
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>
    <link rel="stylesheet" href="/frontend/components/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/th.js"></script>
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

    body {
        margin: 0;
        background: #f4f6f8;
        min-height: 100vh;
        padding-top: 64px;
        /* ความสูง navbar */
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

    /* .field label {
    display: block;
    margin-bottom: 8px;   
    font-weight: 600;
    font-size: 14px;
    color: #333;
} */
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
        background: #fd7e14;
        color: #fff;
        padding: 6px 10px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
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
        <h2>สร้างผู้ใช้</h2>

        <form action="/backend/function/user/create/createUser.php" method="POST" enctype="multipart/form-data"
            onsubmit="return validateForm();">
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
                <input type="hidden" name="title" id="titleHidden">
            </div>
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
                    <input type="text" id="idCard" name="idCard" placeholder="เลขบัตรประชาชน" maxlength='13' required>
                    <small id="idCardError" style="color:red;display:none"></small>
                </div>

                <div class="field">
                    <label for="phoneNumber">เบอร์โทรศัพท์มือถือ</label>
                    <input type="text" id="phoneNumber" name="phoneNumber" maxlength="10" inputmode="numeric"
                        pattern="[0-9]{10}" placeholder="เบอร์โทรศัพท์มือถือ" required>
                    <small id="phoneNumberError" style="color:red;display:none"></small>
                </div>
            </div>
            <div class="form-group row">

                <div class="field">

                    <label for="dateOfBirth">วันเดือนปีเกิด</label>
                    <input type="text" id="dateOfBirth" name="dateOfBirth" placeholder="วันเกิด" readonly>
                </div>


                <div class="field">

                    <label for="sex">เพศ</label>
                    <select name="sex" id='sex' required>
                        <option value="">-- เพศ --</option>
                        <option value="male">ชาย</option>
                        <option value="female">หญิง</option>
                    </select>
                </div>

            </div>
            <div class="form-group row">

                <div class="field">
                    <label for="govType">ประเภทสมาชิก</label>
                    <select name="govType" required>
                        <option value="">-- ประเภทสมาชิก --</option>
                        <option value="ข้าราชการ">ข้าราชการ</option>
                        <option value="ลุูกจ้างประจำ">ลุูกจ้างประจำ</option>
                        <option value="พนักงานราชการ">พนักงานราชการ</option>
                        <option value="ลูกจ้างบำเหน็จรายเดือน">ลูกจ้างบำเหน็จรายเดือน</option>
                    </select>
                </div>

                <div class="field">
                    <label for="phoneOffice">เบอร์โต๊ะทำงาน</label>
                    <input type="text" name="phoneOffice" placeholder="เบอร์โต๊ะทำงาน" maxlength='20' required>
                </div>
            </div>
            <button type="submit" class="btn-submit">เพิ่มผู้ใช้</button>
        </form>


    </div>
    <?php require_once __DIR__ . '/../components/footer.php'; ?>
</body>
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
const minYear = (today.getFullYear() - 59) + 543; // อายุ 59
const maxYear = (today.getFullYear() - 18) + 543; // อายุ 18

const fp = flatpickr("#dateOfBirth", {
    locale: "th",
    dateFormat: "Y-m-d", // ค่าจริง (ค.ศ.)
    altInput: true,
    altFormat: "Y-m-d", // ที่ผู้ใช้พิมพ์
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
const minDate = new Date(currentYear - 59, 0, 1);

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
function toggleOtherTitle(select) {
    const otherBox = document.getElementById("otherTitleBox");
    const otherInput = document.getElementById("otherTitle");
    const hiddenInput = document.getElementById("titleHidden");

    if (select.value === "other") {
        otherBox.style.display = "block";
        otherInput.required = true;
        hiddenInput.value = ""; // รอผู้ใช้พิมพ์
    } else {
        otherBox.style.display = "none";
        otherInput.value = "";
        otherInput.required = false;
        hiddenInput.value = select.value; // นาย / นาง / นางสาว
    }
}

// อัปเดต hidden input ตอนพิมพ์ "อื่นๆ"
document.getElementById("otherTitle").addEventListener("input", function() {
    document.getElementById("titleHidden").value = this.value;
});
</script>
<script>
let isIdCardDuplicate = false;

let isPhoneNumberDuplicate = false;
let isFullNameDuplicate = false;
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

        // if (idCard.length < 13) return;

        clearTimeout(debounceIdCard);

        debounceIdCard = setTimeout(() => {
            fetch(
                    `/backend/function/user/check/check_idCard.php?idCard=${encodeURIComponent(idCard)}`)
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
    const phoneNumberInput = document.getElementById('phoneNumber');
    const phoneNumberError = document.getElementById('phoneNumberError');

    if (!phoneNumberInput) return;

    let debouncePhoneNumber = null;

    phoneNumberInput.addEventListener('input', () => {
        const phoneNumber = phoneNumberInput.value.trim();

        phoneNumberError.style.display = 'none';
        phoneNumberInput.style.borderColor = '#ccc';

        if (phoneNumber.length < 9) return;


        clearTimeout(debouncePhoneNumber);

        debouncePhoneNumber = setTimeout(() => {
            fetch(
                    `/backend/function/user/check/check_phoneNumber.php?phoneNumber=${encodeURIComponent(phoneNumber)}`)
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
                        isPhoneNumberDuplicate = true;

                        phoneNumberError.innerText = data.message;
                        phoneNumberError.style.display = 'block';
                        phoneNumberInput.style.borderColor = 'red';
                    } else {
                        isPhoneNumberDuplicate = false;
                        phoneNumberInput.style.borderColor = 'green';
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
// const titleHidden   = document.getElementById('titleHidden');
const fullNameError = document.getElementById('fullNameError');

function checkFullNameDuplicate() {
    const firstName = firstNameInput.value.trim();
    const lastName = lastNameInput.value.trim();
    // const title    = titleHidden.value.trim();

    fullNameError.style.display = 'none';
    firstNameInput.style.borderColor = '#ccc';
    lastNameInput.style.borderColor = '#ccc';

    if (!firstName || !lastName) return;

    // if (title === 'แอดมินหลัก' ||  firstName === 'แอดมินหลัก' || lastName === 'แอดมินหลัก'
    //     (title + firstName + lastName) === 'แอดมินหลัก') {

    //     isFullNameDuplicate = true;
    //     fullNameError.innerText = 'ไม่สามารถใช้ชื่อ นามสกุล คำนำหน้าว่าแอดมินหลักได้';
    //     fullNameError.style.display = 'block';
    //     firstNameInput.style.borderColor = 'red';
    //     lastNameInput.style.borderColor = 'red';
    //     return;
    // }

    clearTimeout(debounceFullname);

    debounceFullname = setTimeout(() => {
        fetch(
                `/backend/function/user/check/check_fullname.php?firstName=${encodeURIComponent(firstName)}&lastName=${encodeURIComponent(lastName)}`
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
function validateForm() {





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
</script>

</html>