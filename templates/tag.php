<div class="listing-header">
    <h1>Tag: <?= e($tag) ?></h1>
    <p><?= count($posts) ?> post<?= count($posts) !== 1 ? 's' : '' ?> tagged with &ldquo;<?= e($tag) ?>&rdquo;</p>
</div>

<div class="post-list">
    <?php if (empty($posts)): ?>
        <div class="post-card">
            <p>No posts found with this tag.</p>
        </div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <article class="post-card">
                <h2><a href="<?= baseUrl('post/' . e($post['slug'])) ?>"><?= e($post['title']) ?></a><?php if (!empty($post['password'])): ?> <span class="lock-icon" title="Password protected">&#128274;</span><?php endif; ?></h2>
                <div class="post-meta">
                    <?php if ($post['date']): ?>
                        <span><?= e($post['date']) ?></span>
                    <?php endif; ?>
                    <?php if ($post['category']): ?>
                        <a href="<?= baseUrl('category/' . e($post['category'])) ?>"><?= e($post['category']) ?></a>
                    <?php endif; ?>
                </div>
                <?php if (empty($post['password'])): ?>
                    <p class="post-excerpt"><?= e(excerpt($post['body'])) ?></p>
                <?php endif; ?>
                <?php if (!empty($post['tags']) && is_array($post['tags'])): ?>
                    <div class="post-tags">
                        <?php foreach ($post['tags'] as $t): ?>
                            <a href="<?= baseUrl('tag/' . e(trim($t))) ?>" class="tag"><?= e(trim($t)) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div style="margin-top:2rem">
    <a href="<?= baseUrl('/') ?>" class="btn">&larr; Back to Home</a>
</div>