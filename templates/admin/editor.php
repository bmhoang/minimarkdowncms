<div class="admin-content">
    <div class="admin-content-header">
        <h1><?= $mode === 'new' ? 'New' : 'Edit' ?> <?= $type === 'posts' ? 'Post' : 'Page' ?></h1>
        <a href="<?= adminUrl() ?>" class="btn btn-outline">Back</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="editor-form" id="editorForm">
        <input type="hidden" name="_token" value="<?= e($csrf) ?>">

        <div class="editor-grid">
            <div class="editor-main">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" value="<?= e($title) ?>" required placeholder="Enter title..." class="input-lg">
                </div>

                <div class="editor-tabs">
                    <button type="button" class="tab-btn active" data-tab="write">Write</button>
                    <button type="button" class="tab-btn" data-tab="preview">Preview</button>
                </div>

                <div class="tab-content" id="tab-write">
                    <textarea id="body" name="body" rows="20" placeholder="Write your Markdown content here..."><?= e($body) ?></textarea>
                </div>

                <div class="tab-content" id="tab-preview" style="display:none">
                    <div class="preview-area article-body" id="previewArea">
                        <p class="empty-state">Click Preview to see rendered content.</p>
                    </div>
                </div>
            </div>

            <div class="editor-sidebar">
                <div class="sidebar-card">
                    <h3>Metadata</h3>

                    <div class="form-group">
                        <label for="slug">Slug</label>
                        <input type="text" id="slug" name="slug" value="<?= e($slug) ?>" placeholder="auto-generated-from-title">
                    </div>

                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" value="<?= e($date) ?>">
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <input type="text" id="category" name="category" value="<?= e($category) ?>" placeholder="e.g. blog, tutorial">
                    </div>

                    <div class="form-group">
                        <label for="tags">Tags <small>(comma-separated)</small></label>
                        <input type="text" id="tags" name="tags" value="<?= e($tags) ?>" placeholder="e.g. php, cms, markdown">
                    </div>
                </div>

                <div class="sidebar-card">
                    <h3>&#128274; Password Protection</h3>
                    <?php if (!empty($isPasswordProtected)): ?>
                        <p class="pw-status pw-status-on">Currently protected &mdash; leave blank to keep existing password.</p>
                        <div class="form-group">
                            <label for="content_password">New Password <small>(change)</small></label>
                            <input type="password" id="content_password" name="content_password" placeholder="Leave blank to keep current">
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remove_password" value="1"> Remove password protection
                            </label>
                        </div>
                    <?php else: ?>
                        <p class="pw-status pw-status-off">Not protected.</p>
                        <div class="form-group">
                            <label for="content_password">Set Password <small>(optional)</small></label>
                            <input type="password" id="content_password" name="content_password" placeholder="Leave blank = no protection">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="sidebar-card">
                    <h3>Publish</h3>
                    <button type="submit" class="btn btn-primary btn-block"><?= $mode === 'new' ? 'Create' : 'Update' ?></button>
                    <?php if ($mode === 'edit'): ?>
                        <a href="<?= baseUrl(($type === 'posts' ? 'post/' : 'page/') . e($slug)) ?>" target="_blank" class="btn btn-outline btn-block" style="margin-top:0.5rem">View Live</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
(function() {
    var tabs = document.querySelectorAll('.tab-btn');
    tabs.forEach(function(btn) {
        btn.addEventListener('click', function() {
            tabs.forEach(function(b) { b.classList.remove('active'); });
            btn.classList.add('active');
            var target = btn.getAttribute('data-tab');
            document.getElementById('tab-write').style.display = target === 'write' ? '' : 'none';
            document.getElementById('tab-preview').style.display = target === 'preview' ? '' : 'none';

            if (target === 'preview') {
                var body = document.getElementById('body').value;
                var preview = document.getElementById('previewArea');
                // Simple client-side markdown (bold, italic, headings, code, lists)
                var html = body
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/^### (.+)$/gm, '<h3>$1</h3>')
                    .replace(/^## (.+)$/gm, '<h2>$1</h2>')
                    .replace(/^# (.+)$/gm, '<h1>$1</h1>')
                    .replace(/```[\s\S]*?```/g, function(m) {
                        return '<pre><code>' + m.slice(3, -3).replace(/^\w*\n/, '') + '</code></pre>';
                    })
                    .replace(/`([^`]+)`/g, '<code>$1</code>')
                    .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
                    .replace(/\*([^*]+)\*/g, '<em>$1</em>')
                    .replace(/^\- (.+)$/gm, '<li>$1</li>')
                    .replace(/^\d+\. (.+)$/gm, '<li>$1</li>')
                    .replace(/^> (.+)$/gm, '<blockquote>$1</blockquote>')
                    .replace(/\n{2,}/g, '</p><p>')
                    .replace(/\n/g, '<br>');
                html = '<p>' + html + '</p>';
                html = html.replace(/<p>\s*(<h[1-3]>)/g, '$1').replace(/(<\/h[1-3]>)\s*<\/p>/g, '$1');
                html = html.replace(/<p>\s*(<pre>)/g, '$1').replace(/(<\/pre>)\s*<\/p>/g, '$1');
                html = html.replace(/<p>\s*(<blockquote>)/g, '$1').replace(/(<\/blockquote>)\s*<\/p>/g, '$1');
                preview.innerHTML = html || '<p class="empty-state">Nothing to preview.</p>';
            }
        });
    });

    // Vietnamese -> ASCII for slug (matches server)
    var vnMap = {
        "\u00e1": "a", "\u00e0": "a", "\u1ea3": "a", "\u00e3": "a", "\u1ea1": "a",
        "\u0103": "a", "\u1eaf": "a", "\u1eb1": "a", "\u1eb3": "a", "\u1eb5": "a", "\u1eb7": "a",
        "\u00e2": "a", "\u1ea5": "a", "\u1ea7": "a", "\u1ea9": "a", "\u1eab": "a", "\u1ead": "a",
        "\u00e9": "e", "\u00e8": "e", "\u1ebb": "e", "\u1ebd": "e", "\u1eb9": "e",
        "\u00ea": "e", "\u1ebf": "e", "\u1ec1": "e", "\u1ec3": "e", "\u1ec5": "e", "\u1ec7": "e",
        "\u00ed": "i", "\u00ec": "i", "\u1ec9": "i", "\u0129": "i", "\u1ecb": "i",
        "\u00f3": "o", "\u00f2": "o", "\u1ecf": "o", "\u00f5": "o", "\u1ecd": "o",
        "\u00f4": "o", "\u1ed1": "o", "\u1ed3": "o", "\u1ed5": "o", "\u1ed7": "o", "\u1ed9": "o",
        "\u01a1": "o", "\u1edb": "o", "\u1edd": "o", "\u1edf": "o", "\u1ee1": "o", "\u1ee3": "o",
        "\u00fa": "u", "\u00f9": "u", "\u1ee7": "u", "\u0169": "u", "\u1ee5": "u",
        "\u01b0": "u", "\u1ee9": "u", "\u1eeb": "u", "\u1eed": "u", "\u1eef": "u", "\u1ef1": "u",
        "\u00fd": "y", "\u1ef3": "y", "\u1ef7": "y", "\u1ef9": "y", "\u1ef5": "y",
        "\u0111": "d"
    };
    function slugFromTitle(title) {
        var s = title.toLowerCase();
        for (var i = 0; i < s.length; i++) {
            var c = s[i];
            if (vnMap[c] !== undefined) s = s.slice(0, i) + vnMap[c] + s.slice(i + 1);
        }
        return s.replace(/[^a-z0-9\s-]/g, "").replace(/\s+/g, "-").replace(/-+/g, "-").replace(/^-|-$/g, "");
    }
    var titleInput = document.getElementById("title");
    var slugInput = document.getElementById("slug");
    if (titleInput && slugInput && slugInput.value === "") {
        titleInput.addEventListener("input", function() {
            slugInput.value = slugFromTitle(titleInput.value) || "";
        });
    }

    // Tab key in textarea
    document.getElementById('body').addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            e.preventDefault();
            var s = this.selectionStart, end = this.selectionEnd;
            this.value = this.value.substring(0, s) + '    ' + this.value.substring(end);
            this.selectionStart = this.selectionEnd = s + 4;
        }
    });
})();
</script>