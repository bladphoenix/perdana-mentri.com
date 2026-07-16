<?php
// admin/social_form.php
ob_start(); // Enable output buffering for proper header() redirect

$page_title = 'Add Social Link';
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$platform = '';
$icon = 'facebook';
$url = '';
$sort_order = 0;
$is_active = 1;
$error = '';

// Valid icon keys for the select
$icons = ['facebook', 'twitter', 'instagram', 'youtube', 'tiktok', 'linkedin', 'whatsapp', 'telegram', 'link'];

if ($id) {
    $page_title = 'Edit Social Link';
    $stmt = $pdo->prepare("SELECT * FROM social_links WHERE id = ?");
    $stmt->execute([$id]);
    $social = $stmt->fetch();
    if ($social) {
        $platform = $social['platform'];
        $icon = $social['icon'];
        $url = $social['url'];
        $sort_order = (int)$social['sort_order'];
        $is_active = (int)$social['is_active'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $platform = trim($_POST['platform']);
    $icon = trim($_POST['icon']);
    $url = trim($_POST['url']);
    $sort_order = (int)$_POST['sort_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    // Guard against unexpected icon values
    if (!in_array($icon, $icons, true)) {
        $icon = 'link';
    }

    if (empty($platform)) {
        $error = "Platform is required.";
    } else {
        try {
            if ($id) {
                $stmt = $pdo->prepare("UPDATE social_links SET platform = ?, icon = ?, url = ?, sort_order = ?, is_active = ? WHERE id = ?");
                $stmt->execute([$platform, $icon, $url, $sort_order, $is_active, $id]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO social_links (platform, icon, url, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$platform, $icon, $url, $sort_order, $is_active]);
            }
            header('Location: social.php');
            exit;
        } catch (PDOException $e) {
            $error = "An error occurred: " . $e->getMessage();
        }
    }
}
?>

<!-- Page Header -->
<div class="page-header animate-in">
    <h2>
        <i class="fas fa-<?php echo $id ? 'pen-to-square' : 'share-nodes'; ?> me-2" style="color: var(--primary);"></i>
        <?php echo $id ? 'Edit' : 'Add'; ?> Social Link
    </h2>
    <a href="social.php" class="btn-admin-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-lg-6 animate-in">
        <div class="admin-card">
            <div class="card-header">
                <span><i class="fas fa-info-circle me-2" style="color: var(--primary);"></i> Social Link Details</span>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert-admin-danger mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-4">
                        <label for="platform" class="form-label">Platform</label>
                        <input type="text" class="form-control" id="platform" name="platform"
                               value="<?php echo htmlspecialchars($platform); ?>"
                               placeholder="e.g. Facebook, Instagram, YouTube..." required
                               style="font-size: 15px; padding: 12px 14px;">
                    </div>
                    <div class="mb-4">
                        <label for="icon" class="form-label">Icon</label>
                        <select class="form-control" id="icon" name="icon"
                                style="font-size: 15px; padding: 12px 14px;">
                            <?php foreach ($icons as $ic): ?>
                                <option value="<?php echo htmlspecialchars($ic); ?>"
                                    <?php echo $ic === $icon ? 'selected' : ''; ?>>
                                    <?php echo ucfirst($ic); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                            The icon displayed next to this link on the website.
                        </small>
                    </div>
                    <div class="mb-4">
                        <label for="url" class="form-label">URL</label>
                        <input type="text" class="form-control" id="url" name="url"
                               value="<?php echo htmlspecialchars($url); ?>"
                               placeholder="https://facebook.com/yourpage"
                               style="font-family: monospace; font-size: 13px; color: var(--text-secondary);">
                        <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                            The full URL to your profile or page. Example: <code style="background: var(--background); padding: 2px 6px; border-radius: 3px;">https://facebook.com/yourpage</code>
                        </small>
                    </div>
                    <div class="mb-4">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input type="number" class="form-control" id="sort_order" name="sort_order"
                               value="<?php echo htmlspecialchars((string)$sort_order); ?>"
                               placeholder="0"
                               style="font-size: 15px; padding: 12px 14px;">
                        <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                            Lower numbers appear first.
                        </small>
                    </div>
                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_active" name="is_active"
                                   value="1" <?php echo $is_active ? 'checked' : ''; ?>>
                            <label for="is_active" class="form-check-label">Active</label>
                        </div>
                        <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                            Only active links are shown on the website.
                        </small>
                    </div>
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn-admin-primary">
                            <i class="fas fa-save"></i> Save Social Link
                        </button>
                        <a href="social.php" class="btn-admin-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tips Sidebar -->
    <div class="col-lg-6 animate-in">
        <div class="admin-card" style="background: linear-gradient(135deg, rgba(99,102,241,0.03), rgba(139,92,246,0.03)); border: 1px dashed var(--border);">
            <div class="card-body" style="padding: 28px;">
                <h6 style="font-weight: 600; color: var(--primary); margin-bottom: 16px;">
                    <i class="fas fa-lightbulb me-2"></i> Social Link Tips
                </h6>
                <ul style="margin: 0; padding-left: 18px; color: var(--text-secondary); font-size: 13px; line-height: 2;">
                    <li>Enter a clear platform name; it appears as the link label</li>
                    <li>Pick the matching icon so readers recognize the platform</li>
                    <li>Always use the full URL, starting with https://</li>
                    <li>Use Sort Order to control the position of each link</li>
                    <li>Uncheck Active to hide a link without deleting it</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<?php ob_end_flush(); ?>
