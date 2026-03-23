<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle ?? 'Admin') ?> &mdash; Mini CMS Admin</title>
    <link rel="stylesheet" href="<?= baseUrl('assets/admin.css') ?>">
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <header class="admin-header">
        <div class="admin-header-inner">
            <a href="<?= adminUrl() ?>" class="admin-logo">Mini CMS <span>Admin</span></a>
            <nav class="admin-nav">
                <a href="<?= adminUrl() ?>">Dashboard</a>
                <a href="<?= adminUrl('action=new&type=posts') ?>">New Post</a>
                <a href="<?= adminUrl('action=new&type=pages') ?>">New Page</a>
                <a href="<?= adminUrl('action=password') ?>">Password</a>
                <a href="<?= baseUrl('/') ?>" target="_blank">View Site</a>
                <a href="<?= adminUrl('action=logout') ?>" class="logout-link">Logout</a>
            </nav>
        </div>
    </header>
    <?php endif; ?>

    <main class="admin-main">
        <?= $content ?>
    </main>
</body>
</html>