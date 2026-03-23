<div class="password-gate">
    <div class="password-gate-inner">
        <div class="password-gate-icon">&#128274;</div>
        <h1><?= e($item['title']) ?></h1>
        <p class="password-gate-hint">This content is password protected. Enter the password to continue.</p>

        <?php if ($error): ?>
            <div class="password-gate-error">Incorrect password. Please try again.</div>
        <?php endif; ?>

        <form method="post" class="password-gate-form">
            <input type="password" name="_content_password" placeholder="Enter password" autofocus required>
            <button type="submit" class="btn">Unlock</button>
        </form>

        <a href="<?= baseUrl('/') ?>" class="password-gate-back">&larr; Back to Home</a>
    </div>
</div>