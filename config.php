<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'realestate_db');
define('SITE_NAME', 'PrimeEstates');
define('SITE_URL', 'http://localhost/realestate');
define('UPLOAD_DIR', $_SERVER['DOCUMENT_ROOT'] . '/realestate/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('<div style="font-family:sans-serif;padding:30px;background:#fee2e2;border-left:5px solid #dc2626;color:#7f1d1d;max-width:600px;margin:50px auto;border-radius:8px;"><h2>&#9888; Database Connection Failed</h2><p>' . $conn->connect_error . '</p><p>Please ensure XAMPP MySQL is running and the <strong>realestate_db</strong> database has been imported.</p></div>');
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn() { return isset($_SESSION['user_id']); }
function isAdmin() { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function isAgent() { return isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','agent']); }
function redirect($url) { header("Location: $url"); exit; }
function sanitize($d) { return htmlspecialchars(strip_tags(trim($d))); }
function formatPrice($p) { return '&#8369;' . number_format($p, 2); }
function timeAgo($dt) {
    $t = time() - strtotime($dt);
    if ($t < 60) return 'just now';
    if ($t < 3600) return floor($t/60) . 'm ago';
    if ($t < 86400) return floor($t/3600) . 'h ago';
    return floor($t/86400) . 'd ago';
}
function getPropertyImage($img) {
    if ($img && file_exists(UPLOAD_DIR . $img)) return UPLOAD_URL . $img;
    return SITE_URL . '/assets/images/no-image.jpg';
}
function flash($msg, $type='success') { $_SESSION['flash'] = ['msg'=>$msg,'type'=>$type]; }
function getFlash() {
    if (isset($_SESSION['flash'])) { $f=$_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}
?>
