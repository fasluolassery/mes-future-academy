<div style="margin-bottom:20px;display:flex;gap:10px;align-items:center;">
    <a href="<?= APP_URL ?>/admin/blogs" class="btn btn-ghost btn-sm">← Back to Posts</a>
    <?php if ($blog['status'] === 'published'): ?>
    <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($blog['slug']) ?>" target="_blank" class="btn btn-ghost btn-sm">View Live ↗</a>
    <?php endif; ?>
</div>

<div class="admin-form-grid">
    <div>
        <form method="POST" action="<?= APP_URL ?>/admin/blogs/<?= $blog['id'] ?>/edit" id="blog-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

            <div class="admin-form-card">
                <div class="form-group">
                    <label class="form-label">Post Title *</label>
                    <input type="text" name="title" id="title" class="form-control" required
                           value="<?= htmlspecialchars($blog['title']) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Excerpt / Meta Description</label>
                    <textarea name="excerpt" id="excerpt" class="form-control" rows="2"><?= htmlspecialchars($blog['excerpt'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Content * <span style="font-size:0.78rem;color:var(--text-muted);font-weight:400;">(HTML supported)</span></label>
                    <textarea name="content" id="content" class="form-control" rows="22" required><?= htmlspecialchars($blog['content']) ?></textarea>
                </div>
            </div>
        </form>
    </div>

    <div class="admin-form-sidebar">
        <!-- AI Re-Generator -->
        <div class="ai-generator">
            <h3>✨ <span>Regenerate with AI</span></h3>
            <p style="font-size:0.82rem;color:var(--text-secondary);margin-bottom:16px;">Generate fresh content for this post using Gemini 2.5 Pro.</p>

            <div class="form-group">
                <label class="form-label">Topic</label>
                <input type="text" id="ai-topic" class="form-control"
                       value="<?= htmlspecialchars($blog['title']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Keywords</label>
                <input type="text" id="ai-keywords" class="form-control" placeholder="e.g. CBSE, online school">
            </div>
            <div class="form-group">
                <label class="form-label">Tone</label>
                <select id="ai-tone" class="form-control">
                    <option value="informative">Informative</option>
                    <option value="friendly">Friendly &amp; Conversational</option>
                    <option value="authoritative">Authoritative</option>
                    <option value="inspiring">Inspiring</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Length</label>
                <select id="ai-length" class="form-control">
                    <option value="short">Short</option>
                    <option value="medium" selected>Medium</option>
                    <option value="long">Long</option>
                </select>
            </div>
            <button type="button" id="generate-btn" class="btn ai-generate-btn">✨ Regenerate with AI</button>
            <div id="ai-loading" class="ai-loading">
                <div class="ai-spinner"></div>
                Generating with Gemini 2.5 Pro...
            </div>
        </div>

        <!-- Publish settings -->
        <div class="admin-form-card">
            <h3 style="font-size:1rem;margin-bottom:18px;">Settings</h3>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" form="blog-form" class="form-control">
                    <option value="draft" <?= $blog['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $blog['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Featured Image URL</label>
                <input type="url" name="featured_image" form="blog-form" class="form-control"
                       value="<?= htmlspecialchars($blog['featured_image'] ?? '') ?>">
            </div>
            <div style="display:flex;flex-direction:column;gap:10px;">
                <button type="submit" form="blog-form" class="btn btn-primary" style="width:100%;justify-content:center;">💾 Update Post</button>
                <form method="POST" action="<?= APP_URL ?>/admin/blogs/<?= $blog['id'] ?>/delete" class="delete-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                    <button type="submit" class="btn btn-danger" style="width:100%;justify-content:center;">🗑 Delete Post</button>
                </form>
            </div>
        </div>
    </div>
</div>
