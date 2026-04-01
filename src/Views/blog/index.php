<section class="page-hero">
    <div class="container">
        <span class="badge badge-blue" style="margin-bottom:14px;">Learning Resources</span>
        <h1>MES Future Academy <span class="text-gold">Blog</span></h1>
        <p>Educational insights, parenting tips, study strategies, and news from the world of online education.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($blogs)): ?>
        <div style="text-align:center;padding:80px 20px;">
            <div style="font-size:4rem;margin-bottom:16px;">📝</div>
            <h3>No Posts Yet</h3>
            <p style="color:var(--text-secondary);margin-top:8px;">Check back soon — our educators are preparing great content for you!</p>
        </div>
        <?php else: ?>
        <div class="blog-grid">
            <?php foreach ($blogs as $blog): ?>
            <div class="card blog-card">
                <div class="blog-card-img">
                    <?php if (!empty($blog['featured_image'])): ?>
                        <img src="<?= htmlspecialchars($blog['featured_image']) ?>" alt="<?= htmlspecialchars($blog['title']) ?>">
                    <?php else: ?>
                        <div class="blog-card-img-placeholder">📖</div>
                    <?php endif; ?>
                </div>
                <div class="blog-card-body">
                    <div class="blog-card-meta">
                        <?php if (!empty($blog['ai_generated'])): ?>
                        <span class="badge badge-purple">AI Enhanced</span>
                        <?php endif; ?>
                        <span class="blog-card-date"><?= date('M j, Y', strtotime($blog['published_at'] ?? $blog['created_at'])) ?></span>
                    </div>
                    <h3 class="blog-card-title">
                        <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($blog['slug']) ?>"><?= htmlspecialchars($blog['title']) ?></a>
                    </h3>
                    <p class="blog-card-excerpt"><?= htmlspecialchars(substr($blog['excerpt'] ?? '', 0, 130)) ?><?= strlen($blog['excerpt'] ?? '') > 130 ? '...' : '' ?></p>
                    <div class="blog-card-footer">
                        <div class="blog-card-author">
                            <span style="font-size:1rem;">👤</span>
                            <span><?= htmlspecialchars($blog['author_name'] ?? 'MES Team') ?></span>
                        </div>
                        <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($blog['slug']) ?>" class="btn btn-ghost btn-sm">Read →</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="<?= APP_URL ?>/blog?page=<?= $page - 1 ?>">‹</a>
            <?php endif; ?>
            <?php for ($p = max(1, $page - 2); $p <= min($pages, $page + 2); $p++): ?>
                <?php if ($p === $page): ?>
                    <span class="current"><?= $p ?></span>
                <?php else: ?>
                    <a href="<?= APP_URL ?>/blog?page=<?= $p ?>"><?= $p ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            <?php if ($page < $pages): ?>
                <a href="<?= APP_URL ?>/blog?page=<?= $page + 1 ?>">›</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
