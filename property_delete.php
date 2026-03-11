<?php
require_once dirname(__DIR__) . '/includes/config.php';
if (!isAgent()) redirect('../login.php');

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$p = $db->query("SELECT * FROM properties WHERE id=$id")->fetch_assoc();

if (!$p) { flash('Property not found.', 'danger'); redirect('properties.php'); }
if (!isAdmin() && $p['user_id'] != $_SESSION['user_id']) {
    flash('You can only delete your own properties.', 'danger');
    redirect('properties.php');
}

// Delete image file
if ($p['image'] && file_exists(UPLOAD_DIR . $p['image'])) {
    @unlink(UPLOAD_DIR . $p['image']);
}

$db->query("DELETE FROM properties WHERE id=$id");
flash('Property deleted successfully.', 'success');
redirect('properties.php');
?>
