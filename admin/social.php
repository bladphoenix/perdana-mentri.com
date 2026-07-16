<?php
// admin/social.php
$page_title = 'Social Media';
require_once __DIR__ . '/includes/header.php';

// Get all social links ordered by sort_order, id
$stmt = $pdo->query("SELECT * FROM social_links ORDER BY sort_order ASC, id ASC");
$social_links = $stmt->fetchAll();
?>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert-admin-danger mb-4 animate-in">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
</div>
<?php endif; ?>

<!-- Page Header -->
<div class="page-header animate-in">
    <h2><i class="fas fa-share-nodes me-2" style="color: var(--primary);"></i> Social Media</h2>
    <a href="social_form.php" class="btn-admin-primary">
        <i class="fas fa-plus"></i> Add Social Link
    </a>
</div>

<!-- Social Links Table -->
<div class="admin-card animate-in">
    <div class="card-header">
        <span>
            <i class="fas fa-list me-2" style="color: var(--primary);"></i>
            Social Link List
            <span style="color: var(--text-muted); font-weight: 400; font-size: 13px; margin-left: 8px;">
                (<?php echo count($social_links); ?> social links)
            </span>
        </span>
    </div>
    <div class="card-body" style="padding: 0;">
        <?php if (empty($social_links)): ?>
            <div class="empty-state">
                <i class="fas fa-share-nodes"></i>
                <p>No social links yet</p>
                <a href="social_form.php" class="btn-admin-primary">
                    <i class="fas fa-plus"></i> Add First Social Link
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 70px; text-align: center;">Order</th>
                            <th>Platform</th>
                            <th>Icon</th>
                            <th>URL</th>
                            <th style="width: 100px; text-align: center;">Status</th>
                            <th style="width: 100px; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($social_links as $link): ?>
                        <tr>
                            <td style="text-align: center; color: var(--text-muted); font-size: 13px;"><?php echo (int)$link['sort_order']; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 36px; height: 36px; background: var(--primary-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="fas fa-share-nodes" style="color: var(--primary); font-size: 14px;"></i>
                                    </div>
                                    <span style="font-weight: 600; color: var(--text);"><?php echo htmlspecialchars($link['platform']); ?></span>
                                </div>
                            </td>
                            <td>
                                <code style="background: var(--background); padding: 4px 10px; border-radius: 4px; font-size: 12px; color: var(--text-secondary);">
                                    <?php echo htmlspecialchars($link['icon']); ?>
                                </code>
                            </td>
                            <td>
                                <?php if ($link['url'] === '#' || $link['url'] === ''): ?>
                                    <span style="color: var(--text-muted); font-style: italic;">&mdash; not set &mdash;</span>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary);"><?php echo htmlspecialchars($link['url']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <?php if ($link['is_active']): ?>
                                    <span class="badge-admin badge-admin-success">Active</span>
                                <?php else: ?>
                                    <span class="badge-admin badge-admin-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="social_form.php?id=<?php echo $link['id']; ?>" class="btn-action btn-action-edit" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form method="POST" action="social_delete.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this social link?');">
                                        <input type="hidden" name="id" value="<?php echo $link['id']; ?>">
                                        <button type="submit" class="btn-action btn-action-delete" title="Delete">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
