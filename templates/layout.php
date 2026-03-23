<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Mini CMS">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="description" content="<?= e(($pageTitle ?? siteConfig('title')) . ' - Lightweight Markdown CMS') ?>">

    <title><?= e($pageTitle ?? siteConfig('title')) ?> &mdash; <?= e(siteConfig('title')) ?></title>

    <link rel="manifest" href="<?= baseUrl('manifest.json') ?>">
    <link rel="icon" type="image/svg+xml" href="<?= baseUrl('assets/icon.svg') ?>">
    <link rel="apple-touch-icon" href="<?= baseUrl('assets/icon-192.png') ?>">
    <link rel="stylesheet" href="<?= baseUrl('assets/style.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="<?= baseUrl('/') ?>" class="site-logo"><?= e(siteConfig('title')) ?></a>

            <input type="checkbox" id="menu-toggle" class="menu-toggle-input" aria-label="Toggle menu">
            <label for="menu-toggle" class="menu-toggle-btn" aria-label="Menu">
                <span></span><span></span><span></span>
            </label>

            <div class="header-nav-group">
                                <nav class="site-nav">
                    <?php foreach (siteConfig('menu', []) as $item): ?>
                        <a href="<?= baseUrl($item['path']) ?>"><?= e($item['label']) ?></a>
                    <?php endforeach; ?>
                </nav>
                <form class="search-form" action="<?= baseUrl('search') ?>" method="get">
                    <input type="text" name="q" placeholder="Search..." value="<?= e($_GET['q'] ?? '') ?>" aria-label="Search">
                    <button type="submit">Search</button>
                </form>
            </div>
        </div>
    </header>

    <div class="container">
        <?= $content ?>
    </div>

    <footer class="site-footer">
        <p>Powered by Mini Markdown CMS</p>
    </footer>

    <script>
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('<?= baseUrl("sw.js") ?>')
            .catch(function() {});
    }
    document.getElementById('menu-toggle').addEventListener('change', function() {
        document.body.classList.toggle('menu-open', this.checked);
    });
    document.querySelectorAll('.header-nav-group a').forEach(function(link) {
        link.addEventListener('click', function() {
            document.getElementById('menu-toggle').checked = false;
            document.body.classList.remove('menu-open');
        });
    });
    </script>
</body>
</html>