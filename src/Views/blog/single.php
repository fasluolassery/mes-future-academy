<div class="blog-hero">
    <div class="blog-content-wrap">
        <div class="blog-post-meta">
            <a href="<?= APP_URL ?>/blog" style="color:var(--text-muted);font-size:0.88rem;">← All Posts</a>
            <span class="badge badge-blue">Education</span>
            <?php if (!empty($blog['ai_generated'])): ?>
            <span class="badge badge-purple">AI Enhanced</span>
            <?php endif; ?>
        </div>
        <h1 style="font-size:clamp(1.8rem,4vw,3rem);line-height:1.2;margin-bottom:20px;">
            <?= htmlspecialchars($blog['title']) ?>
        </h1>
        <div class="blog-post-meta">
            <div class="blog-card-author">
                <span style="font-size:1.2rem;">👤</span>
                <span style="color:var(--text-secondary);"><?= htmlspecialchars($blog['author_name'] ?? 'MES Team') ?></span>
            </div>
            <span style="color:var(--text-muted);font-size:0.88rem;">
                <?= date('F j, Y', strtotime($blog['published_at'] ?? $blog['created_at'])) ?>
            </span>
        </div>
    </div>
</div>

<section style="padding:0 0 80px;">
    <div class="blog-content-wrap">
        <?php if (!empty($blog['featured_image'])): ?>
        <div style="border-radius:var(--radius);overflow:hidden;margin-bottom:32px;border:1px solid var(--border);">
            <img src="<?= htmlspecialchars($blog['featured_image']) ?>" alt="<?= htmlspecialchars($blog['title']) ?>" style="width:100%;">
        </div>
        <?php endif; ?>

        <div class="blog-content">
            <?= $blog['content'] /* HTML from trusted admin/AI — admin-only input */ ?>
        </div>

        <div style="margin-top:36px;padding:24px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);text-align:center;">
            <p style="color:var(--text-secondary);margin-bottom:16px;">Interested in enrolling your child at MES Future Academy?</p>
            <a href="<?= APP_URL ?>/admission" class="btn btn-gold">🎯 Book a Free Demo Session</a>
        </div>
    </div>
</section>

<!-- Related posts -->
<?php if (!empty($related)): ?>
<section class="section-sm" style="border-top:1px solid var(--border);">
    <div class="container">
        <h3 style="margin-bottom:28px;">More Articles</h3>
        <div class="blog-grid" style="grid-template-columns:repeat(auto-fill,minmax(280px,1fr));">
            <?php foreach (array_slice($related, 0, 3) as $rel): ?>
            <div class="card blog-card">
                <div class="blog-card-img">
                    <?php if (!empty($rel['featured_image'])): ?>
                        <img src="<?= htmlspecialchars($rel['featured_image']) ?>" alt="">
                    <?php else: ?>
                        <div class="blog-card-img-placeholder">📖</div>
                    <?php endif; ?>
                </div>
                <div class="blog-card-body">
                    <h4 class="blog-card-title" style="font-size:1rem;">
                        <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($rel['slug']) ?>"><?= htmlspecialchars($rel['title']) ?></a>
                    </h4>
                    <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($rel['slug']) ?>" class="btn btn-ghost btn-sm">Read →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
