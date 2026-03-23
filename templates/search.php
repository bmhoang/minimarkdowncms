<div class="search-page">
    <div class="listing-header">
        <h1>Search</h1>
    </div>

    <form class="search-form" action="<?= baseUrl('search') ?>" method="get">
        <input type="text" name="q" placeholder="Search articles..." value="<?= e($query) ?>" aria-label="Search">
        <button type="submit">Search</button>
    </form>

    <?php if ($query !== ''): ?>
        <p style="margin-bottom:1.5rem;color:var(--color-text-muted);">
            <?= count($results) ?> result<?= count($results) !== 1 ? 's' : '' ?> for &ldquo;<?= e($query) ?>&rdquo;
        </p>
    <?php endif; ?>

    <?php if (!empty($results)): ?>
        <div class="search-results">
            <?php foreach ($results as $result): ?>
                <div class="search-result">
                    <h3><a href="<?= baseUrl('post/' . e($result['slug'])) ?>"><?= e($result['title']) ?></a></h3>
                    <?php if (!empty($result['snippet']) && (int)($result['has_password'] ?? 0) === 0): ?>
                        <p class="snippet"><?= $result['snippet'] ?></p>
                    <?php endif; ?>
                    <div class="search-result-meta">
                        <?php if (!empty($result['category'])): ?>
                            <a href="<?= baseUrl('category/' . e($result['category'])) ?>"><?= e($result['category']) ?></a>
                        <?php endif; ?>
                        <?php if (!empty($result['tags'])): ?>
                            <span><?= e($result['tags']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif ($query !== ''): ?>
        <div class="post-card">
            <p>No results found. Try a different search term.</p>
        </div>
    <?php endif; ?>
</div>