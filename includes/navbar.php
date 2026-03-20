<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar" id="navbar">
    <div class="container nav-container">
        <a href="index.php" class="logo">
            <img src="assets/images/favicon.png" alt="Logo" class="logo-img" style="height:32px; border-radius:8px;">
            <span>VishX</span>
        </a>
        <ul class="nav-links">
            <li><a href="index.php#hero" class="nav-item active">Home</a></li>
            <li><a href="index.php#about" class="nav-item">About</a></li>
            <li><a href="index.php#projects" class="nav-item">Projects</a></li>
            <li><a href="index.php#services" class="nav-item">Services</a></li>
            <li><a href="index.php#contact" class="nav-item">Contact</a></li>
            <li><a href="admin/login.php" class="btn btn-outline" style="padding:0.4rem 1rem; font-size:0.85rem; margin-left:1rem;">Login</a></li>
        </ul>
    </div>
</nav>
