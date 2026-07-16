<?php
// admin/provinces.php
$page_title = 'Provinces';
require_once __DIR__ . '/includes/header.php';

// Get all provinces with article count
$stmt = $pdo->query("SELECT p.*, COUNT(a.id) as article_count
                      FROM provinces p
                      LEFT JOIN articles a ON p.id = a.province_id
                      GROUP BY p.id
                      ORDER BY p.name ASC");
$provinces = $stmt->fetchAll();
?>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert-admin-danger mb-4 animate-in">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
</div>
<?php endif; ?>

<!-- Page Header -->
<div class="page-header animate-in">
    <h2><i class="fas fa-map-marker-alt me-2" style="color: var(--primary);"></i> Provinces</h2>
    <a href="province_form.php" class="btn-admin-primary">
        <i class="fas fa-plus"></i> Add Province
    </a>
</div>

<!-- Provinces Table -->
<div class="admin-card animate-in">
    <div class="card-header">
        <span>
            <i class="fas fa-list me-2" style="color: var(--primary);"></i>
            Province List
            <span style="color: var(--text-muted); font-weight: 400; font-size: 13px; margin-left: 8px;">
                (<?php echo count($provinces); ?> provinces)
            </span>
        </span>
    </div>
    <div class="card-body" style="padding: 0;">
        <?php if (empty($provinces)): ?>
            <div class="empty-state">
                <i class="fas fa-map-marker-alt"></i>
                <p>No provinces yet</p>
                <a href="province_form.php" class="btn-admin-primary">
                    <i class="fas fa-plus"></i> Add First Province
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">ID</th>
                            <th>Name (English)</th>
                            <th>Name (Indonesian)</th>
                            <th>Slug</th>
                            <th style="width: 100px; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($provinces as $prov): ?>
                        <tr>
                            <td style="color: var(--text-muted); font-size: 13px;">#<?php echo $prov['id']; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 36px; height: 36px; background: var(--primary-light); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="fas fa-map-marker-alt" style="color: var(--primary); font-size: 14px;"></i>
                                    </div>
                                    <span style="font-weight: 600; color: var(--text);"><?php echo htmlspecialchars($prov['name']); ?></span>
                                </div>
                            </td>
                            <td>
                                <span style="color: var(--text-secondary);"><?php echo htmlspecialchars($prov['name_id']); ?></span>
                            </td>
                            <td>
                                <code style="background: var(--background); padding: 4px 10px; border-radius: 4px; font-size: 12px; color: var(--text-secondary);">
                                    /<?php echo htmlspecialchars($prov['slug']); ?>
                                </code>
                            </td>
                            <td>
                                <div class="d-flex gap-2 justify-content-center">
                                    <a href="province_form.php?id=<?php echo $prov['id']; ?>" class="btn-action btn-action-edit" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form method="POST" action="province_delete.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this province? Articles in this province will be unassigned.');">
                                        <input type="hidden" name="id" value="<?php echo $prov['id']; ?>">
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
