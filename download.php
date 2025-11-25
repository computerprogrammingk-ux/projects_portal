<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    exit('Bad request');
}

$sub = getSubmissionById($id);
if (!$sub) {
    http_response_code(404);
    exit('Submission not found');
}

// ===== التحقق من الصلاحيات =====
$user_id  = $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? '';
$authorized = false;

if ($user_role === 'teacher') {
    $proj = getProjectById($sub['project_id']);
    if ($proj && (int)$proj['teacher_id'] === (int)$user_id) $authorized = true;
} elseif ($user_role === 'student') {
    if ((int)$sub['student_id'] === (int)$user_id) $authorized = true;
} elseif ($user_role === 'admin') {
    $authorized = true;
}

if (!$authorized) {
    http_response_code(403);
    exit('Forbidden');
}

// ===== تحديد المسار الصحيح للملف =====
$filename_db = basename(trim($sub['file_path'])); // مثل os_6913336682aa8.zip

// مسار مجلد الرفع الرئيسي
$upload_base = rtrim(UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

// تحقق من المسار الكامل الفعلي
if (file_exists($upload_base . $filename_db)) {
    $path = $upload_base . $filename_db;
} elseif (file_exists(__DIR__ . '/uploads/' . $filename_db)) {
    $path = __DIR__ . '/uploads/' . $filename_db;
} elseif (file_exists($sub['file_path'])) {
    $path = $sub['file_path'];
} else {
    http_response_code(404);
    error_log('File missing: ' . $filename_db);
    exit('❌ الملف غير موجود على الخادم.');
}

// ===== إرسال الملف =====
session_write_close();
if (ob_get_level()) ob_end_clean();

$filename = basename($sub['file_name'] ?: $filename_db);

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($path));

flush();
readfile($path);
exit;
?>
