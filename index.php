<?php
// يتطلب ملفات الإعدادات والدوال
require_once 'includes/config.php';
require_once 'includes/functions.php';

// ===== بداية الموجه الذكي =====

// تحليل الرابط المطلوب لمعرفة هل هو طلب تنزيل أم لا
$request_uri = $_SERVER['REQUEST_URI'];
$is_download_request = false;

// طريقة بسيطة للتحقق إذا كان الرابط يحتوي على "download.php"
if (isset($_GET['action']) && $_GET['action'] === 'download') {

    $is_download_request = true;
}

// --- الحالة الأولى: إذا كان هذا طلب تنزيل ---
if ($is_download_request) {
    
    // --- بداية كود التنزيل المدمج ---
    
    // التحقق من أن المستخدم مسجل دخوله
    if (!isLoggedIn()) {
        // إذا لم يكن مسجل دخول، لا تفعل شيئاً أو أرسل خطأ
        http_response_code(403 ); // Forbidden
        die('يجب تسجيل الدخول لتنزيل الملفات.');
    }

    // التحقق من وجود معرّف التسليم
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        http_response_code(400 );
        die('معرّف تسليم غير صالح.');
    }
    $submission_id = intval($_GET['id']);

    // جلب بيانات التسليم
    $submission = getSubmissionById($submission_id);
    if (!$submission) {
        http_response_code(404 );
        die('التسليم غير موجود.');
    }

    // التحقق من الصلاحيات
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];
    $is_authorized = false;
    if ($user_role === 'teacher') {
        $project = getProjectById($submission['project_id']);
        if ($project && isset($project['teacher_id']) && $project['teacher_id'] == $user_id) {
            $is_authorized = true;
        }
    } elseif ($user_role === 'student') {
        if ($submission['student_id'] == $user_id) {
            $is_authorized = true;
        }
    }

    if (!$is_authorized) {
        http_response_code(403 );
        die('ليس لديك صلاحية لتنزيل هذا الملف.');
    }

    // تحديد المسار الفعلي للملف
    $file_path_on_disk = UPLOAD_DIR . $submission['file_path'];

    // التحقق من وجود الملف
    if (!file_exists($file_path_on_disk) || !is_readable($file_path_on_disk)) {
        http_response_code(404 );
        error_log("File not found or not readable: " . $file_path_on_disk);
        die('خطأ: الملف المصدر غير موجود على الخادم أو لا يمكن قراءته.');
    }

    // مسح أي مخرجات سابقة لضمان سلامة الملف
    if (ob_get_level()) {
        ob_end_clean();
    }

    // إرسال ترويسات التنزيل
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($submission['file_name']) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file_path_on_disk));

    // قراءة وإرسال الملف
    flush();
    readfile($file_path_on_disk);
    exit; // إنهاء التنفيذ تماماً بعد التنزيل

    // --- نهاية كود التنزيل المدمج ---

} 
// --- الحالة الثانية: إذا لم يكن طلب تنزيل، اعرض الصفحة الرئيسية ---
else {
    // هذا هو الكود الأصلي لصفحتك الرئيسية
    if (isLoggedIn()) {
        header('Location: ' . SITE_URL . 'dashboard.php');
        exit;
    }
    // بما أننا سنعرض HTML، يجب أن يكون هذا الجزء هو الأخير
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - الصفحة الرئيسية</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-box animate-slide-in-up">
                <div class="auth-header">
    <!-- بداية: إضافة الشعار -->
    <img src="<?php echo SITE_URL; ?>images/tabuk.png" alt="شعار بوابة المشاريع" class="auth-logo">
    <!-- نهاية: إضافة الشعار -->
    
    <h1>بوابة رفع مشاريع الطلاب</h1>
    <p>منصة متكاملة لرفع مشاريع الطلاب والحصول على تقييمات من المدرسين</p>
</div>


                <div style="text-align: center; margin: 2rem 0;">
                    <p style="font-size: 1.1rem; color: var(--gray); margin-bottom: 1.5rem;">
                        اختر نوع حسابك للبدء
                    </p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <a href="<?php echo SITE_URL; ?>login.php" class="btn btn-primary btn-lg">
                            تسجيل الدخول
                        </a>
                        <a href="<?php echo SITE_URL; ?>register.php" class="btn btn-outline btn-lg">
                            إنشاء حساب
                        </a>
                    </div>
                </div>

                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--gray-light);">
                    <h3 style="text-align: center; margin-bottom: 1rem;">المميزات</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 0.5rem 0;">✓ رفع سهل للمشاريع</li>
                        <li style="padding: 0.5rem 0;">✓ تتبع التسليمات</li>
                        <li style="padding: 0.5rem 0;">✓ تقييمات من المدرسين</li>
                        <li style="padding: 0.5rem 0;">✓ ملاحظات وتعليقات</li>
                        <li style="padding: 0.5rem 0;">✓ واجهة سهلة الاستخدام</li>
                        <li style="padding: 0.5rem 0;">✓ دعم أنواع ملفات متعددة</li>
                    </ul>
                </div>

                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-light); font-size: 0.875rem; color: var(--gray);">
                    <!-- <p><strong>بيانات تجريبية:</strong></p>
                    <p>طالب: student1 / password</p>
                    <p>مدرس: teacher1 / password</p> -->
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo SITE_URL; ?>js/script.js"></script>
</body>
</html>
<?php
} // نهاية جملة else
?>
