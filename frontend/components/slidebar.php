<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}

?>

<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar" id="sidebar">
    <ul class="menu">

<li class="user-info">
    <img src="/public/user.png" alt="user">
    <span><?= htmlspecialchars($_SESSION['fullname']) ?></span>
</li>

        <li>
            <a href="../../frontend/dashboard/dashboard.php"
               class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-line"></i>
                <span>แดชบอร์ด</span>
            </a>
        </li>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'MainAdmin'): ?>
        <li>
            <a href="../../frontend/user/user.php"
               class="<?= $currentPage === 'user.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-user-gear"></i>
                <span>ผู้ใช้ระบบ</span>
            </a>
        </li>
        <?php endif; ?>

        <li>
            <a href="../../frontend/member/member.php"
               class="<?= $currentPage === 'member.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-users"></i>
                <span>สมาชิก</span>
            </a>
        </li>

        <!-- <li>
            <a href="../../frontend/member/search.php"
               class="<?= $currentPage === 'search.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>ค้นหาสมาชิก</span>
            </a>
        </li> -->

        <li>
            <a href="../../frontend/payment/payment.php"
               class="<?= $currentPage === 'payment.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-money-bill-wave"></i>
                <span>จ่ายเงินสงเคราะห์นอกราชการ</span>
            </a>
        </li>

    </ul>
</aside>
