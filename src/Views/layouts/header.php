<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$isAdmin     = !empty($_SESSION['is_admin']);
?>
<nav class="navbar">
    <div class="container navbar-inner">
        <a href="<?= APP_URL ?>/" class="navbar-brand">
            <div class="navbar-logo-icon">🎓</div>
            <div>
                <span class="brand-mes">MES</span>
                <span class="brand-name">Future Academy<span class="brand-sub">Online School · CBSE</span></span>
            </div>
        </a>

        <div class="navbar-nav">
            <a href="<?= APP_URL ?>/"          class="<?= $currentPath === '/' ? 'active' : '' ?>">Home</a>
            <a href="<?= APP_URL ?>/about"     class="<?= $currentPath === '/about' ? 'active' : '' ?>">About</a>
            <a href="<?= APP_URL ?>/courses"   class="<?= $currentPath === '/courses' ? 'active' : '' ?>">Courses</a>
            <a href="<?= APP_URL ?>/blog"      class="<?= str_starts_with($currentPath, '/blog') ? 'active' : '' ?>">Blog</a>
            <a href="<?= APP_URL ?>/admission" class="<?= $currentPath === '/admission' ? 'active' : '' ?>">Admissions</a>
            <a href="<?= APP_URL ?>/contact"   class="<?= $currentPath === '/contact' ? 'active' : '' ?>">Contact</a>
        </div>

        <div class="navbar-actions">
            <?php if ($isAdmin): ?>
                <a href="<?= APP_URL ?>/admin" class="btn btn-primary btn-sm">Admin Panel</a>
            <?php else: ?>
                <a href="<?= APP_URL ?>/admission" class="btn btn-gold btn-sm">Apply Now</a>
            <?php endif; ?>
        </div>

        <div class="hamburger" id="hamburger" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </div>
    </div>

    <div class="mobile-menu" id="mobile-menu">
        <a href="<?= APP_URL ?>/">Home</a>
        <a href="<?= APP_URL ?>/about">About</a>
        <a href="<?= APP_URL ?>/courses">Courses</a>
        <a href="<?= APP_URL ?>/blog">Blog</a>
        <a href="<?= APP_URL ?>/admission">Admissions</a>
        <a href="<?= APP_URL ?>/contact">Contact</a>
        <?php if ($isAdmin): ?>
            <a href="<?= APP_URL ?>/admin">Admin Panel</a>
            <a href="<?= APP_URL ?>/logout">Logout</a>
        <?php else: ?>
            <a href="<?= APP_URL ?>/admission" class="btn btn-gold btn-sm" style="margin-top:8px; text-align:center;">Apply Now</a>
        <?php endif; ?>
    </div>
</nav>
