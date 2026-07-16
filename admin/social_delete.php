<?php
// admin/social_delete.php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: social.php");
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM social_links WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        $_SESSION['error'] = "Failed to delete social link: " . $e->getMessage();
    }
}

header("Location: social.php");
exit;
?>
