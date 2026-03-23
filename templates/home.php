<div class="content-grid">
    <main class="post-list">
        <?php if (empty($posts)): ?>
            <div class="post-card">
                <h2>Welcome to Mini CMS</h2>
                <p class="post-excerpt">No posts yet. Add Markdown files to the <code>content/posts/</code> directory to get started.</p>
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
                            <?php foreach ($post['tags'] as $tag): ?>
                                <a href="<?= baseUrl('tag/' . e(trim($tag))) ?>" class="tag"><?= e(trim($tag)) ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <aside class="sidebar">
        <?php if (!empty($tags)): ?>
            <div class="sidebar-section">
                <h3>Tags</h3>
                <div class="tag-cloud">
                    <?php foreach ($tags as $tag => $count): ?>
                        <a href="<?= baseUrl('tag/' . e($tag)) ?>" class="tag"><?= e($tag) ?> (<?= $count ?>)</a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($categories)): ?>
            <div class="sidebar-section">
                <h3>Categories</h3>
                <ul class="category-list">
                    <?php foreach ($categories as $cat => $count): ?>
                        <li>
                            <a href="<?= baseUrl('category/' . e($cat)) ?>">
                                <span><?= e($cat) ?></span>
                                <span class="count"><?= $count ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </aside>
</div>