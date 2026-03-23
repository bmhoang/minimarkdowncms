<div class="listing-header">
    <h1>Category: <?= e($category) ?></h1>
    <p><?= count($posts) ?> post<?= count($posts) !== 1 ? 's' : '' ?> in &ldquo;<?= e($category) ?>&rdquo;</p>
</div>

<div class="post-list">
    <?php if (empty($posts)): ?>
        <div class="post-card">
            <p>No posts found in this category.</p>
        </div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <article class="post-card">
                <h2><a href="<?= baseUrl('post/' . e($post['slug'])) ?>"><?= e($post['title']) ?></a><?php if (!empty($post['password'])): ?> <span class="lock-icon" title="Password protected">&#128274;</span><?php endif; ?></h2>
                <div class="post-meta">
                    <?php if ($post['date']): ?>
                        <span><?= e($post['date']) ?></span>
                    <?php endif; ?>
                </div>
                <?php if (empty($post['password'])): ?>
                    <p class="post-excerpt"><?= e(excerpt($post['body'])) ?></p>
                <?php endif; ?>
                <?php if (!empty($post['tags']) && is_array($post['tags'])): ?>
                    <div class="post-tags">
                        <?php foreach ($post['tags'] as $tag): ?>
                            <a href="<?= baseUrl('tag/' . e(trim($tag))) ?>" class="tag"><?= e(trim($tag)) ?></a>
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