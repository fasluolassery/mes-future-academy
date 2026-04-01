<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> — MES Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>">
</head>
<body>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="admin-sidebar">
        <div class="admin-sidebar-logo">
            <div class="logo-icon">🎓</div>
            <div>
                <h2>MES Admin</h2>
                <span>Future Academy</span>
            </div>
        </div>

        <nav class="admin-nav">
            <div class="admin-nav-section">Main</div>
            <a href="<?= APP_URL ?>/admin" class="<?= str_ends_with($_SERVER['REQUEST_URI'], '/admin') ? 'active' : '' ?>">
                <span class="nav-icon">📊</span> Dashboard
            </a>

            <div class="admin-nav-section">Content</div>
            <a href="<?= APP_URL ?>/admin/blogs" class="<?= str_contains($_SERVER['REQUEST_URI'], '/admin/blogs') ? 'active' : '' ?>">
                <span class="nav-icon">📝</span> Blog Posts
            </a>
            <a href="<?= APP_URL ?>/admin/blogs/create">
                <span class="nav-icon">✨</span> New Post (AI)
            </a>

            <div class="admin-nav-section">Students</div>
            <a href="<?= APP_URL ?>/admin/admissions" class="<?= str_contains($_SERVER['REQUEST_URI'], '/admin/admissions') ? 'active' : '' ?>">
                <span class="nav-icon">🎓</span> Admissions
            </a>

            <div class="admin-nav-section">Site</div>
            <a href="<?= APP_URL ?>/" target="_blank">
                <span class="nav-icon">🌐</span> View Website ↗
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <div class="admin-user">
                <?php if (!empty($user['picture'])): ?>
                <img src="<?= htmlspecialchars($user['picture']) ?>" alt="<?= htmlspecialchars($user['name']) ?>">
                <?php else: ?>
                <div style="width:34px;height:34px;border-radius:50%;background:var(--accent-blue);display:flex;align-items:center;justify-content:center;font-weight:700;"><?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?></div>
                <?php endif; ?>
                <div style="flex:1;min-width:0;">
                    <div class="admin-user-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($user['name'] ?? '') ?></div>
                    <div class="admin-user-role">Administrator</div>
                </div>
                <a href="<?= APP_URL ?>/logout" title="Logout" style="color:var(--text-muted);font-size:1.1rem;flex-shrink:0;">⏏</a>
            </div>
        </div>
    </aside>

    <!-- Main content -->
    <div class="admin-main">
        <div class="admin-topbar">
            <h1><?= htmlspecialchars($pageTitle ?? '') ?></h1>
            <?php if (!empty($topbarActions)): ?>
            <?= $topbarActions ?>
            <?php endif; ?>
        </div>

        <div class="admin-content">
            <?php if (!empty($flash)): ?>
            <div class="flash flash-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </div>
</div>

<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>
</html>
