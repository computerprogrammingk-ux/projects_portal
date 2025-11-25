<?php
// ===== إعدادات قاعدة البيانات =====
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'projects_portal');

// إنشاء الاتصال
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("خطأ في الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// تعيين الترميز
$conn->set_charset("utf8mb4");

// ===== إعدادات الموقع =====
define('SITE_TITLE', 'بوابة رفع مشاريع الطلاب');
define('SITE_URL', 'http://localhost/projects_portal/');
define('SITE_NAME', 'منصة المشاريع');

// ===== إعدادات الملفات =====
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . 'uploads/');
define('MAX_FILE_SIZE', 52428800); // 50MB
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'zip', 'rar', 'txt', 'pptx', 'xlsx', 'jpg', 'png', 'jpeg', 'gif']);

// ===== إعدادات الجلسة =====
define('SESSION_TIMEOUT', 3600); // ساعة واحدة
define('REMEMBER_ME_DAYS', 30);

// ===== إعدادات البريد الإلكتروني =====
define('MAIL_FROM', 'noreply@projects-portal.com');
define('MAIL_FROM_NAME', SITE_NAME);

// ===== إعدادات الأمان =====
define('PASSWORD_MIN_LENGTH', 6);
define('PASSWORD_HASH_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_HASH_OPTIONS', ['cost' => 10]);

// ===== إعدادات الصفحات =====
define('ITEMS_PER_PAGE', 10);
define('ADMIN_ITEMS_PER_PAGE', 20);

// ===== بدء الجلسة =====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===== دوال الأمان والتنظيف =====

/**
 * تنظيف المدخلات
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * التحقق من تسجيل الدخول
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * الحصول على دور المستخدم الحالي
 */
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

/**
 * التحقق من دور معين
 */
function hasRole($role) {
    return isLoggedIn() && $_SESSION['role'] === $role;
}

/**
 * التحقق من أدوار متعددة
 */
function hasAnyRole($roles) {
    if (!isLoggedIn()) return false;
    return in_array($_SESSION['role'], (array)$roles);
}

/**
 * إعادة التوجيه إذا لم يكن مسجل دخول
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . SITE_URL . 'login.php');
        exit;
    }
}

/**
 * التحقق من دور معين مع إعادة التوجيه
 */
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        header('Location: ' . SITE_URL . 'index.php');
        exit;
    }
}

/**
 * التحقق من أدوار متعددة مع إعادة التوجيه
 */
function requireAnyRole($roles) {
    requireLogin();
    if (!hasAnyRole($roles)) {
        header('Location: ' . SITE_URL . 'index.php');
        exit;
    }
}

/**
 * تسجيل النشاط
 */
function logActivity($action, $description = '', $table_name = null, $record_id = null) {
    global $conn;
    
    $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;
    $ip = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
    $action = $conn->real_escape_string($action);
    $description = $conn->real_escape_string($description);
    $table_name = $table_name ? $conn->real_escape_string($table_name) : null;
    $record_id = $record_id ? intval($record_id) : null;
    
    $user_id_sql = $user_id ? intval($user_id) : 'NULL';
    $table_name_sql = $table_name ? "'$table_name'" : 'NULL';
    $record_id_sql = $record_id ? intval($record_id) : 'NULL';
    
    $query = "INSERT INTO activity_logs (user_id, action, description, table_name, record_id, ip_address, user_agent) 
              VALUES ($user_id_sql, '$action', '$description', $table_name_sql, $record_id_sql, '$ip', '$user_agent')";
    
    return $conn->query($query);
}

/**
 * إنشاء إشعار
 */
function createNotification($user_id, $title, $message, $type = 'info', $related_id = null, $related_type = null) {
    global $conn;
    
    $user_id = intval($user_id);
    $title = $conn->real_escape_string($title);
    $message = $conn->real_escape_string($message);
    $type = $conn->real_escape_string($type);
    $related_id = $related_id ? intval($related_id) : 'NULL';
    $related_type = $related_type ? $conn->real_escape_string($related_type) : 'NULL';
    
    $query = "INSERT INTO notifications (user_id, title, message, type, related_id, related_type) 
              VALUES ($user_id, '$title', '$message', '$type', $related_id, $related_type)";
    
    return $conn->query($query);
}

/**
 * التحقق من صحة البريد الإلكتروني
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * تنسيق التاريخ والوقت
 */
function formatDate($date, $format = 'd/m/Y H:i') {
    if (empty($date)) return '-';
    return date($format, strtotime($date));
}

/**
 * حساب الوقت المتبقي
 */
function getTimeRemaining($due_date) {
    $now = new DateTime();
    $due = new DateTime($due_date);
    
    if ($now > $due) {
        return '<span style="color: #ef4444;">انتهت المهلة</span>';
    }
    
    $interval = $now->diff($due);
    
    if ($interval->days > 0) {
        return $interval->days . ' يوم و ' . $interval->h . ' ساعة';
    }
    
    if ($interval->h > 0) {
        return $interval->h . ' ساعة و ' . $interval->i . ' دقيقة';
    }
    
    return $interval->i . ' دقيقة';
}

/**
 * التحقق من امتداد الملف
 */
function isValidFileExtension($filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, ALLOWED_EXTENSIONS);
}

/**
 * توليد اسم ملف فريد
 */
function generateUniqueFileName($original_name) {
    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    $name = pathinfo($original_name, PATHINFO_FILENAME);

    // السماح بالأحرف العربية والإنجليزية والأرقام وبعض الرموز فقط
    $name = preg_replace('/[^a-zA-Z0-9_\-\p{Arabic}\s]/u', '', $name);

    // استبدال المسافات بشرطة سفلية
    $name = preg_replace('/\s+/', '_', trim($name));

    // إضافة رقم فريد لضمان عدم التكرار
    return $name . '_' . uniqid() . '.' . $ext;
}


/**
 * تنسيق حجم الملف
 */
function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    
    return round($bytes, 2) . ' ' . $units[$pow];
}

/**
 * معالج الأخطاء
 */
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    logActivity('ERROR', "خطأ: $errstr في $errfile على السطر $errline");
    return false;
});

/**
 * معالج الاستثناءات
 */
set_exception_handler(function($exception) {
    logActivity('EXCEPTION', $exception->getMessage());
    error_log($exception->getMessage());
});

// إنشاء مجلد الرفع إذا لم يكن موجوداً
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
?>
