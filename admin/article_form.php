<?php
// admin/article_form.php
ob_start(); // Enable output buffering for proper header() redirect

function compressImage($sourcePath, $destPath, $mimeType, $maxWidth = 1200, $quality = 80) {
    switch ($mimeType) {
        case 'image/jpeg': $src = @imagecreatefromjpeg($sourcePath); break;
        case 'image/png':  $src = @imagecreatefrompng($sourcePath);  break;
        case 'image/webp': $src = @imagecreatefromwebp($sourcePath); break;
        default: return copy($sourcePath, $destPath);
    }
    if (!$src) return copy($sourcePath, $destPath);

    $origW = imagesx($src);
    $origH = imagesy($src);
    $newW  = $origW > $maxWidth ? $maxWidth : $origW;
    $newH  = (int) round($origH * ($newW / $origW));

    $dst = imagecreatetruecolor($newW, $newH);
    if ($mimeType === 'image/png') {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefilledrectangle($dst, 0, 0, $newW, $newH,
            imagecolorallocatealpha($dst, 255, 255, 255, 127));
    }
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
    imagedestroy($src);

    switch ($mimeType) {
        case 'image/jpeg': $ok = imagejpeg($dst, $destPath, $quality); break;
        case 'image/png':  $ok = imagepng($dst, $destPath, 8);         break;
        case 'image/webp': $ok = imagewebp($dst, $destPath, $quality); break;
        default: $ok = false;
    }
    imagedestroy($dst);
    return $ok;
}

$page_title = 'Write Article';
require_once __DIR__ . '/includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$title = '';
$slug = '';
$content = '';
$image_path = '';
$category_id = '';
$province_id = null;
$is_breaking = 0;
$is_hero = 0;
$is_trending = 0;
$is_editor_pick = 0;
$is_video = 0;
$published_at = date('Y-m-d\TH:i');

$error = '';
$old_image_path = '';

if ($id) {
    $page_title = 'Edit Article';
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $art = $stmt->fetch();
    if ($art) {
        $title = $art['title'];
        $slug = $art['slug'];
        $content = $art['content'];
        $image_path = $art['image_path'];
        $old_image_path = $art['image_path']; // Store original for preservation
        $category_id = $art['category_id'];
        $province_id = $art['province_id'];
        $is_breaking = $art['is_breaking'];
        $is_hero = $art['is_hero'];
        $is_trending = $art['is_trending'];
        $is_editor_pick = $art['is_editor_pick'];
        $is_video = $art['is_video'];
        $published_at = date('Y-m-d\TH:i', strtotime($art['published_at']));
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']);
    if (empty($slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    }

    $content = $_POST['content'];
    $category_id = $_POST['category_id'];
    $province_id = ($_POST['province_id'] !== "" ? (int)$_POST['province_id'] : null);
    $is_breaking = isset($_POST['is_breaking']) ? 1 : 0;
    $is_hero = isset($_POST['is_hero']) ? 1 : 0;
    $is_trending = isset($_POST['is_trending']) ? 1 : 0;
    $is_editor_pick = isset($_POST['is_editor_pick']) ? 1 : 0;
    $is_video = isset($_POST['is_video']) ? 1 : 0;
    $published_at = $_POST['published_at'];

    // Preserve old image if no new upload
    $image_path = $old_image_path;

    // Handle File Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $detectedMime = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($detectedMime, $allowedMimes)) {
            $error = "Unsupported file format. Use JPG, PNG, WebP, or GIF.";
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = "Maximum image size is 5MB.";
        } else {
            $uploadDir = '../assets/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'][$detectedMime];
            $fileName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetPath = $uploadDir . $fileName;

            $tmpPath = $_FILES['image']['tmp_name'];
            $uploaded = ($detectedMime === 'image/gif')
                ? move_uploaded_file($tmpPath, $targetPath)
                : compressImage($tmpPath, $targetPath, $detectedMime);

            if ($uploaded) {
                $image_path = 'assets/uploads/' . $fileName;
            } else {
                $error = "Failed to upload image.";
            }
        }
    }

    if (empty($title) || empty($content) || empty($category_id)) {
        $error = "Title, category, and content are required.";
    } elseif (empty($error)) {
        try {
            if ($id) {
                $stmt = $pdo->prepare("UPDATE articles SET title=?, slug=?, content=?, image_path=?, category_id=?, province_id=?, is_breaking=?, is_hero=?, is_trending=?, is_editor_pick=?, is_video=?, published_at=? WHERE id=?");
                $stmt->bindValue(1, $title);
                $stmt->bindValue(2, $slug);
                $stmt->bindValue(3, $content);
                $stmt->bindValue(4, $image_path);
                $stmt->bindValue(5, $category_id);
                $stmt->bindValue(6, $province_id, $province_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmt->bindValue(7, $is_breaking);
                $stmt->bindValue(8, $is_hero);
                $stmt->bindValue(9, $is_trending);
                $stmt->bindValue(10, $is_editor_pick);
                $stmt->bindValue(11, $is_video);
                $stmt->bindValue(12, $published_at);
                $stmt->bindValue(13, $id);
                $stmt->execute();
            } else {
                $stmt = $pdo->prepare("INSERT INTO articles (title, slug, content, image_path, category_id, province_id, is_breaking, is_hero, is_trending, is_editor_pick, is_video, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bindValue(1, $title);
                $stmt->bindValue(2, $slug);
                $stmt->bindValue(3, $content);
                $stmt->bindValue(4, $image_path);
                $stmt->bindValue(5, $category_id);
                $stmt->bindValue(6, $province_id, $province_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
                $stmt->bindValue(7, $is_breaking);
                $stmt->bindValue(8, $is_hero);
                $stmt->bindValue(9, $is_trending);
                $stmt->bindValue(10, $is_editor_pick);
                $stmt->bindValue(11, $is_video);
                $stmt->bindValue(12, $published_at);
                $stmt->execute();
            }
            header('Location: articles.php');
            exit;
        } catch (PDOException $e) {
            $error = "An error occurred: " . $e->getMessage();
        }
    }
}

// Fetch categories for dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// Fetch provinces for dropdown
$provinces = $pdo->query("SELECT id, name FROM provinces ORDER BY name ASC")->fetchAll();
?>

<!-- Page Header -->
<div class="page-header animate-in">
    <h2>
        <i class="fas fa-<?php echo $id ? 'pen-to-square' : 'file-circle-plus'; ?> me-2" style="color: var(--primary);"></i>
        <?php echo $id ? 'Edit' : 'Write'; ?> Article
    </h2>
    <a href="articles.php" class="btn-admin-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<?php if ($error): ?>
    <div class="alert-admin-danger mb-4 animate-in">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
    <div class="row g-4">
        <!-- Left Column: Main Content -->
        <div class="col-lg-8 animate-in">
            <!-- Title & Slug -->
            <div class="admin-card mb-4">
                <div class="card-header">
                    <span><i class="fas fa-heading me-2" style="color: var(--primary);"></i> Main Information</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Article Title</label>
                        <input type="text" class="form-control" id="title" name="title"
                               value="<?php echo htmlspecialchars($title); ?>"
                               placeholder="Enter an engaging article title..." required
                               style="font-size: 16px; padding: 12px 14px; font-weight: 500;">
                    </div>
                    <div class="mb-0">
                        <label for="slug" class="form-label">URL Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug"
                               value="<?php echo htmlspecialchars($slug); ?>"
                               placeholder="Leave blank to generate automatically"
                               style="font-family: monospace; font-size: 13px; color: var(--text-secondary);">
                    </div>
                </div>
            </div>

            <!-- Content Editor -->
            <div class="admin-card">
                <div class="card-header">
                    <span><i class="fas fa-align-left me-2" style="color: var(--primary);"></i> Article Content</span>
                </div>
                <div class="card-body">
                    <textarea class="form-control summernote" id="content" name="content" required><?php echo $content; ?></textarea>
                </div>
            </div>
        </div>

        <!-- Right Column: Settings -->
        <div class="col-lg-4 animate-in">
            <!-- Publish Button -->
            <div class="admin-card mb-4">
                <div class="card-body" style="padding: 20px;">
                    <button type="submit" class="btn-admin-primary w-100 justify-content-center" style="padding: 14px; font-size: 15px;">
                        <i class="fas fa-paper-plane"></i>
                        <?php echo $id ? 'Update Article' : 'Publish'; ?>
                    </button>
                </div>
            </div>

            <!-- Category & Date -->
            <div class="admin-card mb-4">
                <div class="card-header">
                    <span><i class="fas fa-cog me-2" style="color: var(--primary);"></i> Settings</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Select Category...</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="province_id" class="form-label">Province</label>
                        <select class="form-select" id="province_id" name="province_id">
                            <option value="">— National / None —</option>
                            <?php foreach ($provinces as $p): ?>
                                <option value="<?php echo $p['id']; ?>" <?php echo ($province_id !== null && $province_id == $p['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($p['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label for="published_at" class="form-label">Publish Date</label>
                        <input type="datetime-local" class="form-control" id="published_at" name="published_at"
                               value="<?php echo $published_at; ?>">
                    </div>
                </div>
            </div>

            <!-- Image Upload -->
            <div class="admin-card mb-4">
                <div class="card-header">
                    <span><i class="fas fa-image me-2" style="color: var(--primary);"></i> Featured Image</span>
                </div>
                <div class="card-body">
                    <?php if ($image_path): ?>
                        <div class="mb-3" style="position: relative;">
                            <img src="../<?php echo htmlspecialchars($image_path); ?>" alt="Current Image"
                                 style="width: 100%; max-height: 180px; object-fit: cover; border-radius: var(--radius-sm); border: 2px solid var(--border);">
                            <span style="position: absolute; top: 8px; left: 8px; background: var(--success); color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600;">
                                <i class="fas fa-check me-1"></i> Current image
                            </span>
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                        <?php echo $image_path ? 'Upload a new image to replace' : 'Upload image (JPG, PNG, WebP)'; ?>
                    </small>
                </div>
            </div>

            <!-- Display Settings -->
            <div class="admin-card mb-4">
                <div class="card-header">
                    <span><i class="fas fa-sliders me-2" style="color: var(--primary);"></i> Display Settings</span>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3" style="padding: 10px 10px 10px 36px; background: var(--background); border-radius: var(--radius-sm);">
                        <input class="form-check-input" type="checkbox" id="is_hero" name="is_hero" value="1" <?php echo $is_hero ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_hero" style="font-weight: 500; font-size: 13px;">
                            <i class="fas fa-star me-1" style="color: var(--warning);"></i> Set as Hero Banner
                        </label>
                    </div>
                    <div class="form-check mb-3" style="padding: 10px 10px 10px 36px; background: var(--background); border-radius: var(--radius-sm);">
                        <input class="form-check-input" type="checkbox" id="is_breaking" name="is_breaking" value="1" <?php echo $is_breaking ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_breaking" style="font-weight: 500; font-size: 13px;">
                            <i class="fas fa-bolt me-1" style="color: var(--danger);"></i> Breaking News Ticker
                        </label>
                    </div>
                    <div class="form-check mb-3" style="padding: 10px 10px 10px 36px; background: var(--background); border-radius: var(--radius-sm);">
                        <input class="form-check-input" type="checkbox" id="is_trending" name="is_trending" value="1" <?php echo $is_trending ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_trending" style="font-weight: 500; font-size: 13px;">
                            <i class="fas fa-fire me-1" style="color: #f97316;"></i> Sidebar Trending
                        </label>
                    </div>
                    <div class="form-check mb-3" style="padding: 10px 10px 10px 36px; background: var(--background); border-radius: var(--radius-sm);">
                        <input class="form-check-input" type="checkbox" id="is_editor_pick" name="is_editor_pick" value="1" <?php echo $is_editor_pick ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_editor_pick" style="font-weight: 500; font-size: 13px;">
                            <i class="fas fa-award me-1" style="color: var(--success);"></i> Editor's Pick
                        </label>
                    </div>
                    <div class="form-check" style="padding: 10px 10px 10px 36px; background: var(--background); border-radius: var(--radius-sm);">
                        <input class="form-check-input" type="checkbox" id="is_video" name="is_video" value="1" <?php echo $is_video ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_video" style="font-weight: 500; font-size: 13px;">
                            <i class="fas fa-video me-1" style="color: var(--info);"></i> Video Article
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<?php ob_end_flush(); ?>
