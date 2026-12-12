<?php
require_once __DIR__ . '/includes/functions.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('POST only'); }
if (!isset($_SESSION['csrf_token']) || !isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) { http_response_code(403); exit('bad CSRF token'); }

$data   = sanitize_all($_POST);
$errors = validate_form($data);
$ajax   = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';

if ($ajax) {
    header('Content-Type: application/json');
    echo json_encode($errors ? ['success' => false, 'errors' => $errors] : ['success' => true, 'html' => render_result($data)]);
    exit;
}
// Non-JavaScript fallback: full page
include 'includes/header.php';
if ($errors) {
    echo '<section class="card"><h2>Please fix these</h2><ul class="error-list">';
    foreach ($errors as $m) echo '<li>' . e($m) . '</li>';
    echo '</ul><a class="btn" href="index.php">Back to form</a></section>';
} else {
    echo render_result($data);
}
include 'includes/footer.php';
