<!-- <?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /frontend/auth/login.php");
    exit;
}

?> -->

<nav class="navbar">
    <div class="nav-left">
        <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
        <img src='/public/logo.png'>
        LDD Cremation
    </div>

    <div class="nav-right">
    
      <button type="text" class="fullname-btn"><?= htmlspecialchars($_SESSION['fullname']) ?></button>

        <form action="/backend/function/logout.php" method="POST" class="logout-form">
            <button type="submit" class="logout-btn">ออกจากระบบ</button>
        </form>
    </div>
</nav>
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('mainContent');

    sidebar.classList.toggle('sidebar-collapsed');
    main.classList.toggle('main-full');
}
</script>


