<div class="admin-content">
    <div class="admin-content-header">
        <h1>Change Password</h1>
        <a href="<?= adminUrl() ?>" class="btn btn-outline">Back</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="password-form-wrap">
        <form method="post" class="password-form">
            <input type="hidden" name="_token" value="<?= e($csrf) ?>">

            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required minlength="4" placeholder="Minimum 4 characters">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Repeat password">
            </div>

            <button type="submit" class="btn btn-primary">Change Password</button>
        </form>
    </div>
</div>