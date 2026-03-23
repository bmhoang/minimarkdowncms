<article class="article">
    <header class="article-header">
        <h1><?= e($post['title']) ?></h1>
        <div class="post-meta">
            <?php if ($post['date']): ?>
                <span><?= e($post['date']) ?></span>
            <?php endif; ?>
            <?php if ($post['category']): ?>
                <a href="<?= baseUrl('category/' . e($post['category'])) ?>"><?= e($post['category']) ?></a>
            <?php endif; ?>
        </div>
        <?php if (!empty($post['tags']) && is_array($post['tags'])): ?>
            <div class="post-tags">
                <?php foreach ($post['tags'] as $tag): ?>
                    <a href="<?= baseUrl('tag/' . e(trim($tag))) ?>" class="tag"><?= e(trim($tag)) ?></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </header>

    <div class="article-body">
        <?= $html ?>
    </div>

    <footer class="article-footer">
        <a href="<?= baseUrl('/') ?>" class="btn">&larr; Back to Home</a>
    </footer>
</article>