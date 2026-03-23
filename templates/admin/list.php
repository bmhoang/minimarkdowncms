<div class="admin-content">
    <div class="admin-content-header">
        <h1>Dashboard</h1>
        <div class="header-actions">
            <a href="<?= adminUrl('action=new&type=posts') ?>" class="btn btn-primary">+ New Post</a>
            <a href="<?= adminUrl('action=new&type=pages') ?>" class="btn btn-outline">+ New Page</a>
        </div>
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <section class="content-section">
        <h2>Posts (<?= count($posts) ?>)</h2>
        <?php if (empty($posts)): ?>
            <p class="empty-state">No posts yet.</p>
        <?php else: ?>
            <div class="content-table-wrap">
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                        <tr>
                            <td>
                                <a href="<?= adminUrl('action=edit&type=posts&slug=' . e($post['slug'])) ?>"><?= e($post['title']) ?></a>
                                <?php if (!empty($post['tags']) && is_array($post['tags'])): ?>
                                    <div class="table-tags">
                                        <?php foreach ($post['tags'] as $tag): ?>
                                            <span class="mini-tag"><?= e(trim($tag)) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?= e($post['category']) ?></td>
                            <td><?= e($post['date']) ?></td>
                            <td class="actions-cell">
                                <a href="<?= adminUrl('action=edit&type=posts&slug=' . e($post['slug'])) ?>" class="btn-sm">Edit</a>
                                <a href="<?= baseUrl('post/' . e($post['slug'])) ?>" target="_blank" class="btn-sm btn-sm-outline">View</a>
                                <form method="post" action="<?= adminUrl('action=delete') ?>" class="inline-form" onsubmit="return confirm('Delete this post?')">
                                    <input type="hidden" name="_token" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="type" value="posts">
                                    <input type="hidden" name="slug" value="<?= e($post['slug']) ?>">
                                    <button type="submit" class="btn-sm btn-sm-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="content-section">
        <h2>Pages (<?= count($pages) ?>)</h2>
        <?php if (empty($pages)): ?>
            <p class="empty-state">No pages yet.</p>
        <?php else: ?>
            <div class="content-table-wrap">
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pages as $page): ?>
                        <tr>
                            <td><a href="<?= adminUrl('action=edit&type=pages&slug=' . e($page['slug'])) ?>"><?= e($page['title']) ?></a></td>
                            <td><?= e($page['date']) ?></td>
                            <td class="actions-cell">
                                <a href="<?= adminUrl('action=edit&type=pages&slug=' . e($page['slug'])) ?>" class="btn-sm">Edit</a>
                                <a href="<?= baseUrl('page/' . e($page['slug'])) ?>" target="_blank" class="btn-sm btn-sm-outline">View</a>
                                <form method="post" action="<?= adminUrl('action=delete') ?>" class="inline-form" onsubmit="return confirm('Delete this page?')">
                                    <input type="hidden" name="_token" value="<?= e($csrf) ?>">
                                    <input type="hidden" name="type" value="pages">
                                    <input type="hidden" name="slug" value="<?= e($page['slug']) ?>">
                                    <button type="submit" class="btn-sm btn-sm-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>