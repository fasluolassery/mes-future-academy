<div style="margin-bottom:20px;">
    <a href="<?= APP_URL ?>/admin/blogs" class="btn btn-ghost btn-sm">← Back to Posts</a>
</div>

<div class="admin-form-grid">
    <!-- Main form -->
    <div>
        <form method="POST" action="<?= APP_URL ?>/admin/blogs/create" id="blog-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
            <input type="hidden" name="ai_generated" id="ai_generated" value="0">

            <div class="admin-form-card">
                <div class="form-group">
                    <label class="form-label">Post Title *</label>
                    <input type="text" name="title" id="title" class="form-control" required
                           placeholder="Enter a compelling blog title...">
                </div>

                <div class="form-group">
                    <label class="form-label">Excerpt / Meta Description</label>
                    <textarea name="excerpt" id="excerpt" class="form-control" rows="2"
                              placeholder="A brief summary (shown in search results and blog listing)..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Content * <span style="font-size:0.78rem;color:var(--text-muted);font-weight:400;">(HTML supported)</span></label>
                    <textarea name="content" id="content" class="form-control" rows="20" required
                              placeholder="Write your blog content here... (HTML tags supported: h2, h3, p, ul, ol, li, strong, em)"></textarea>
                </div>
            </div>
        </form>
    </div>

    <!-- Sidebar -->
    <div class="admin-form-sidebar">

        <!-- AI Generator -->
        <div class="ai-generator">
            <h3>✨ <span>AI Blog Generator</span></h3>
            <p style="font-size:0.82rem;color:var(--text-secondary);margin-bottom:16px;">Powered by Gemini 2.5 Pro. Fill in the details and let AI write your blog post.</p>

            <div class="form-group">
                <label class="form-label">Topic *</label>
                <input type="text" id="ai-topic" class="form-control"
                       placeholder="e.g. Benefits of online learning for kids">
            </div>

            <div class="form-group">
                <label class="form-label">Keywords</label>
                <input type="text" id="ai-keywords" class="form-control"
                       placeholder="e.g. CBSE, online school, small batches">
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
                    <option value="short">Short (400–600 words)</option>
                    <option value="medium" selected>Medium (700–900 words)</option>
                    <option value="long">Long (1200–1500 words)</option>
                </select>
            </div>

            <button type="button" id="generate-btn" class="btn ai-generate-btn">
                ✨ Generate with AI
            </button>

            <div id="ai-loading" class="ai-loading">
                <div class="ai-spinner"></div>
                Generating your blog post with Gemini 2.5 Pro...
            </div>
        </div>

        <!-- Publish settings -->
        <div class="admin-form-card">
            <h3 style="font-size:1rem;margin-bottom:18px;">Publish Settings</h3>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" form="blog-form" class="form-control">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Featured Image URL</label>
                <input type="url" name="featured_image" form="blog-form" class="form-control"
                       placeholder="https://example.com/image.jpg">
            </div>
            <button type="submit" form="blog-form" class="btn btn-primary" style="width:100%;justify-content:center;">
                💾 Save Post
            </button>
        </div>

    </div>
</div>

<script>
// Sync ai_generated hidden field
document.getElementById('generate-btn')?.addEventListener('click', () => {
    document.getElementById('ai_generated').value = '1';
});
</script>
