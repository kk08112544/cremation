<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
    * {
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        margin: 0;
        height: 100vh;
        background: linear-gradient(135deg, #dfe1e9ff, #e3e0e6ff);
        display: flex;
        justify-content: flex-start;
        /* 👉 ชิดขวา */
        align-items: center;
        padding-right: 40px;
        /* เว้นระยะจากขอบขวา */
    }


    .login-container {
        width: 100%;
        max-width: 400px;
        background: #ffffff;
        padding: 30px 25px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        margin-left: 120px;
    }

    .login-container h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
    }

    .form-group input:focus {
        outline: none;
        border-color: #667eea;
    }

    .btn-login {
        width: 100%;
        padding: 12px;
        background: #44b123ff;
        border: none;
        border-radius: 8px;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-login:hover {
        background: #5563c1;
    }

    .footer-text {
        text-align: center;
        margin-top: 15px;
        font-size: 13px;
        color: #777;
    }

    /* 📱 Mobile */
    @media (max-width: 480px) {
        .login-container {
            margin: 0 15px;
            padding: 25px 20px;
        }

        .login-container h2 {
            font-size: 20px;
        }
    }

    .password-group {
        position: relative;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 18px;
        color: #777;
    }

    .toggle-password:hover {
        color: #333;
    }

    .bg-image {
        position: absolute;
        right: 20px;
        bottom: 80px;
        /* 👈 เพิ่มค่านี้ = รูปจะขยับขึ้น */
        max-height: 70%;
        max-width: 70%;
        z-index: 1;
    }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="page-container">


<?php if (isset($_SESSION['error'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: "<?= htmlspecialchars($_SESSION['error'], ENT_QUOTES) ?>",
        
        showConfirmButton: false,
        timer: 3000
    });
});
</script>
<?php unset($_SESSION['error']);?>
<?php endif; ?>



<?php if (isset($_SESSION['logout'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: "<?= htmlspecialchars($_SESSION['logout'], ENT_QUOTES) ?>",
        showConfirmButton: false,
        timer: 3000
    });
});
</script>
<?php unset($_SESSION['logout']);?>
 <?php
        // แสดงแล้วลบ
        session_unset();
        session_destroy();
    ?>
<?php endif; ?>

        <!-- ฝั่งซ้าย (เว้นหรือใส่สี) -->
        <div class="left-space"></div>

        <!-- ฝั่งขวา (รูป + login) -->
        <div class="right-content">
            <img src="/public/login_officer.png" class="bg-image" alt="illustration">

            <div class="login-container">
                <h2>เข้าสู่ระบบ</h2>

                <form action="/backend/function/auth/logindb.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="cardPhone" placeholder="บัตรประชาชนหรือหมายเลขโทรศัพท์" required>
                    </div>

                    <div class="form-group password-group">
                        <input type="password" name="password" id="password" placeholder="รหัสผ่าน" required>
                        <span class="toggle-password" onclick="togglePassword()">👁</span>
                    </div>

                    <input type="submit" value="เข้าสู่ระบบ" class="btn-login">
                </form>

                <div class="footer-text">© 2025 Your System</div>
            </div>
        </div>

    </div>
</body>

<script>
function togglePassword() {
    const passwordInput = document.getElementById("password");
    const type = passwordInput.getAttribute("type");

    passwordInput.setAttribute(
        "type",
        type === "password" ? "text" : "password"
    );
}
</script>

</html>