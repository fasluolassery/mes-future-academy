<!-- Stats row -->
<div class="admin-stats">
    <div class="admin-stat-card">
        <div class="admin-stat-icon" style="background:rgba(30,127,255,0.15);">📝</div>
        <div>
            <div class="admin-stat-num"><?= $stats['total_blogs'] ?></div>
            <div class="admin-stat-label">Total Posts</div>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-icon" style="background:rgba(34,197,94,0.15);">✅</div>
        <div>
            <div class="admin-stat-num"><?= $stats['published_blogs'] ?></div>
            <div class="admin-stat-label">Published</div>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-icon" style="background:rgba(245,200,66,0.15);">🎓</div>
        <div>
            <div class="admin-stat-num"><?= $stats['new_admissions'] ?></div>
            <div class="admin-stat-label">New Enquiries</div>
        </div>
    </div>
    <div class="admin-stat-card">
        <div class="admin-stat-icon" style="background:rgba(124,58,237,0.15);">👥</div>
        <div>
            <div class="admin-stat-num"><?= $stats['total_admissions'] ?></div>
            <div class="admin-stat-label">Total Enquiries</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

    <!-- Recent Admissions -->
    <div class="admin-table-wrap">
        <div class="admin-table-header">
            <h3>Recent Enquiries</h3>
            <a href="<?= APP_URL ?>/admin/admissions" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentAdmissions)): ?>
                <tr><td colspan="3" style="text-align:center;color:var(--text-muted);padding:32px;">No enquiries yet</td></tr>
                <?php else: ?>
                <?php foreach ($recentAdmissions as $a): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($a['student_name']) ?></strong>
                        <div style="font-size:0.78rem;color:var(--text-muted);"><?= htmlspecialchars($a['email']) ?></div>
                    </td>
                    <td style="color:var(--text-secondary);"><?= htmlspecialchars($a['class_applying']) ?></td>
                    <td>
                        <?php
                        $badges = ['new'=>'badge-gold','contacted'=>'badge-blue','enrolled'=>'badge-green','rejected'=>'badge-red'];
                        $badge  = $badges[$a['status']] ?? 'badge-gray';
                        ?>
                        <span class="badge <?= $badge ?>"><?= ucfirst($a['status']) ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Blogs -->
    <div class="admin-table-wrap">
        <div class="admin-table-header">
            <h3>Recent Blog Posts</h3>
            <a href="<?= APP_URL ?>/admin/blogs/create" class="btn btn-primary btn-sm">+ New Post</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentBlogs)): ?>
                <tr><td colspan="3" style="text-align:center;color:var(--text-muted);padding:32px;">No posts yet</td></tr>
                <?php else: ?>
                <?php foreach ($recentBlogs as $b): ?>
                <tr>
                    <td>
                        <span style="font-size:0.9rem;font-weight:500;"><?= htmlspecialchars(substr($b['title'], 0, 40)) ?><?= strlen($b['title']) > 40 ? '…' : '' ?></span>
                        <?php if (!empty($b['ai_generated'])): ?>
                        <span class="badge badge-purple" style="font-size:0.68rem;padding:2px 8px;margin-left:6px;">AI</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge <?= $b['status'] === 'published' ? 'badge-green' : 'badge-gray' ?>"><?= ucfirst($b['status']) ?></span></td>
                    <td style="color:var(--text-muted);font-size:0.82rem;"><?= date('M j', strtotime($b['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- Quick actions -->
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:24px;">
    <a href="<?= APP_URL ?>/admin/blogs/create" class="card" style="padding:24px;display:flex;align-items:center;gap:14px;text-decoration:none;color:inherit;">
        <span style="font-size:1.8rem;">✨</span>
        <div><strong>Generate Blog with AI</strong><div style="font-size:0.82rem;color:var(--text-secondary);">Use Gemini 2.5 Pro</div></div>
    </a>
    <a href="<?= APP_URL ?>/admin/admissions" class="card" style="padding:24px;display:flex;align-items:center;gap:14px;text-decoration:none;color:inherit;">
        <span style="font-size:1.8rem;">📋</span>
        <div><strong>Review Admissions</strong><div style="font-size:0.82rem;color:var(--text-secondary);"><?= $stats['new_admissions'] ?> new enquiries</div></div>
    </a>
    <a href="<?= APP_URL ?>/" target="_blank" class="card" style="padding:24px;display:flex;align-items:center;gap:14px;text-decoration:none;color:inherit;">
        <span style="font-size:1.8rem;">🌐</span>
        <div><strong>View Website</strong><div style="font-size:0.82rem;color:var(--text-secondary);">Opens in new tab ↗</div></div>
    </a>
</div>
