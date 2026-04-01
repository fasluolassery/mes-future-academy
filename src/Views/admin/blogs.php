<div style="display:flex;justify-content:flex-end;margin-bottom:20px;gap:10px;">
    <a href="<?= APP_URL ?>/admin/blogs/create" class="btn btn-primary">✨ New Post (AI)</a>
</div>

<div class="admin-table-wrap">
    <div class="admin-table-header">
        <h3>All Blog Posts (<?= count($blogs) ?>)</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Status</th>
                <th>AI</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($blogs)): ?>
            <tr>
                <td colspan="6" style="text-align:center;padding:60px;color:var(--text-muted);">
                    No blog posts yet. <a href="<?= APP_URL ?>/admin/blogs/create">Create your first one →</a>
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($blogs as $blog): ?>
            <tr>
                <td style="max-width:320px;">
                    <strong style="display:block;font-size:0.92rem;"><?= htmlspecialchars(substr($blog['title'], 0, 60)) ?><?= strlen($blog['title']) > 60 ? '…' : '' ?></strong>
                    <span style="font-size:0.78rem;color:var(--text-muted);">/blog/<?= htmlspecialchars($blog['slug']) ?></span>
                </td>
                <td style="color:var(--text-secondary);font-size:0.88rem;"><?= htmlspecialchars($blog['author_name'] ?? '—') ?></td>
                <td><span class="badge <?= $blog['status'] === 'published' ? 'badge-green' : 'badge-gray' ?>"><?= ucfirst($blog['status']) ?></span></td>
                <td><?= !empty($blog['ai_generated']) ? '<span class="badge badge-purple" style="font-size:0.72rem;">AI</span>' : '<span style="color:var(--text-muted);">—</span>' ?></td>
                <td style="color:var(--text-muted);font-size:0.82rem;white-space:nowrap;"><?= date('M j, Y', strtotime($blog['created_at'])) ?></td>
                <td>
                    <div class="table-actions">
                        <?php if ($blog['status'] === 'published'): ?>
                        <a href="<?= APP_URL ?>/blog/<?= htmlspecialchars($blog['slug']) ?>" target="_blank" class="btn btn-ghost btn-sm" title="View">👁</a>
                        <?php endif; ?>
                        <a href="<?= APP_URL ?>/admin/blogs/<?= $blog['id'] ?>/edit" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="<?= APP_URL ?>/admin/blogs/<?= $blog['id'] ?>/delete" class="delete-form" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
