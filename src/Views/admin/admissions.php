<div class="admin-table-wrap">
    <div class="admin-table-header">
        <h3>Admission Enquiries (<?= count($admissions) ?>)</h3>
        <div style="display:flex;gap:8px;align-items:center;">
            <span class="badge badge-gold"><?= array_sum(array_map(fn($a) => $a['status'] === 'new' ? 1 : 0, $admissions)) ?> New</span>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Parent</th>
                <th>Contact</th>
                <th>Class</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($admissions)): ?>
            <tr>
                <td colspan="6" style="text-align:center;padding:60px;color:var(--text-muted);">
                    No admission enquiries received yet.
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($admissions as $a): ?>
            <?php
            $badges = ['new'=>'badge-gold','contacted'=>'badge-blue','enrolled'=>'badge-green','rejected'=>'badge-red'];
            $badge  = $badges[$a['status']] ?? 'badge-gray';
            ?>
            <tr>
                <td>
                    <strong><?= htmlspecialchars($a['student_name']) ?></strong>
                </td>
                <td style="color:var(--text-secondary);font-size:0.88rem;"><?= htmlspecialchars($a['parent_name']) ?></td>
                <td>
                    <div style="font-size:0.85rem;"><?= htmlspecialchars($a['email']) ?></div>
                    <div style="font-size:0.82rem;color:var(--text-muted);"><?= htmlspecialchars($a['phone']) ?></div>
                </td>
                <td>
                    <span class="badge badge-blue"><?= htmlspecialchars($a['class_applying']) ?></span>
                </td>
                <td style="color:var(--text-muted);font-size:0.82rem;white-space:nowrap;">
                    <?= date('M j, Y', strtotime($a['created_at'])) ?>
                </td>
                <td>
                    <form method="POST" action="<?= APP_URL ?>/admin/admissions/<?= $a['id'] ?>/status">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <select name="status" class="status-select form-control"
                                style="padding:6px 10px;font-size:0.82rem;width:130px;"
                                onchange="this.form.submit()">
                            <option value="new"       <?= $a['status'] === 'new'       ? 'selected' : '' ?>>New</option>
                            <option value="contacted" <?= $a['status'] === 'contacted' ? 'selected' : '' ?>>Contacted</option>
                            <option value="enrolled"  <?= $a['status'] === 'enrolled'  ? 'selected' : '' ?>>Enrolled</option>
                            <option value="rejected"  <?= $a['status'] === 'rejected'  ? 'selected' : '' ?>>Rejected</option>
                        </select>
                    </form>
                </td>
            </tr>
            <?php if (!empty($a['message'])): ?>
            <tr style="background:rgba(255,255,255,0.015);">
                <td colspan="6" style="padding:10px 20px 16px;font-size:0.82rem;color:var(--text-muted);">
                    💬 <em><?= htmlspecialchars($a['message']) ?></em>
                </td>
            </tr>
            <?php endif; ?>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
