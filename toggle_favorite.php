<?php
require_once 'includes/config.php';

if (!isLoggedIn()) {
    // Check if it's AJAX
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        echo json_encode(['status' => 'login']);
        exit;
    }
    redirect('login.php');
}

$db = getDB();
$pid = (int)($_GET['id'] ?? 0);
$uid = $_SESSION['user_id'];
$back = sanitize($_GET['back'] ?? '');

if ($pid) {
    $check = $db->prepare("SELECT id FROM favorites WHERE user_id=? AND property_id=?");
    $check->bind_param('ii', $uid, $pid);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $del = $db->prepare("DELETE FROM favorites WHERE user_id=? AND property_id=?");
        $del->bind_param('ii', $uid, $pid);
        $del->execute();
        $status = 'removed';
        $msg = 'Removed from favorites.';
    } else {
        $ins = $db->prepare("INSERT INTO favorites (user_id, property_id) VALUES (?,?)");
        $ins->bind_param('ii', $uid, $pid);
        $ins->execute();
        $status = 'added';
        $msg = 'Added to favorites!';
    }
}

// AJAX response
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    echo json_encode(['status' => $status ?? 'error']);
    exit;
}

flash($msg ?? '', $status === 'added' ? 'success' : 'info');
$redirect = $back === 'properties' ? 'properties.php' : "property.php?id=$pid";
redirect($redirect);
?>
