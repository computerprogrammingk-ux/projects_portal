<?php
$page_title = 'تفاصيل المشروع';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireRole('student');

$project_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$student_id = $_SESSION['user_id'];
$user = getUserById($student_id);

$project = getProjectById($project_id);
if (!$project) {
    header('Location: courses.php');
    exit;
}

// التحقق من تسجيل الطالب في المقرر
global $conn;
$check = $conn->query("SELECT * FROM course_enrollments WHERE course_id = {$project['course_id']} AND student_id = $student_id");
if ($check->num_rows === 0) {
    header('Location: courses.php');
    exit;
}

$submission = getStudentSubmission($project_id, $student_id);
$feedback = $submission ? getFeedback($submission['id']) : null;

$error = '';
$success = '';

// معالجة رفع الملف
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['project_file'])) {
    $file = $_FILES['project_file'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'حدث خطأ في رفع الملف. رمز الخطأ: ' . $file['error'];
    } elseif ($file['size'] > MAX_FILE_SIZE) {
        $error = 'حجم الملف يتجاوز الحد المسموح به (50 ميجابايت).';
    } elseif (!isValidFileExtension($file['name'])) {
        $error = 'نوع الملف غير مدعوم. الصيغ المسموح بها: ' . implode(', ', ALLOWED_EXTENSIONS);
    } else {
        // 1. إنشاء اسم ملف فريد
        $unique_filename = generateUniqueFileName($file['name']);
        
        // 2. تحديد المسار الكامل للحفظ على الخادم
        $destination_path = UPLOAD_DIR . $unique_filename;
        
        // 3. محاولة نقل الملف
        if (move_uploaded_file($file['tmp_name'], $destination_path)) {
            
            // ========================================================
            // ===== هذا هو السطر الذي تم تصحيحه بشكل نهائي =====
            // ========================================================
            // نمرر اسم الملف الفريد فقط ($unique_filename) بدلاً من المسار الكامل
            $submission_id = submitProject(
                $project_id, 
                $student_id, 
                $file['name'],       // اسم الملف الأصلي
                $unique_filename,    // اسم الملف الفريد الذي سيتم تخزينه في قاعدة البيانات
                $file['size']
            );
            
            if ($submission_id) {
                $success = 'تم رفع المشروع بنجاح!';
                // إعادة تحميل بيانات التسليم بعد النجاح
                $submission = getStudentSubmission($project_id, $student_id);
                $feedback = $submission ? getFeedback($submission['id']) : null;
            } else {
                $error = 'حدث خطأ في حفظ بيانات التسليم في قاعدة البيانات.';
                // إذا فشل الحفظ في قاعدة البيانات، يجب حذف الملف الذي تم رفعه
                unlink($destination_path);
            }
        } else {
            $error = 'فشل في نقل الملف إلى مجلد الرفع. تحقق من صلاحيات المجلد.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <!-- ... (بقية الكود يبقى كما هو) ... -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - <?php echo htmlspecialchars($project['title']); ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
</head>
<body>
    <!-- ... (بقية الكود يبقى كما هو تماماً) ... -->
    <!-- الرأس -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <span class="logo-icon">📚</span>
                <span class="logo-text">منصة المشاريع</span>
            </div>

            <button class="menu-toggle" id="menuToggle">
                <span class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>

            <nav class="nav" id="navMenu">
                <a href="<?php echo SITE_URL; ?>dashboard.php" class="nav-link">لوحة التحكم</a>
                <a href="<?php echo SITE_URL; ?>student/courses.php" class="nav-link">مقرراتي</a>
                <a href="<?php echo SITE_URL; ?>student/submissions.php" class="nav-link">تسليماتي</a>
                
                <div class="nav-user">
                    <span class="user-name"><?php echo sanitize($user['full_name']); ?></span>
                    <a href="<?php echo SITE_URL; ?>logout.php" class="btn btn-sm btn-outline">تسجيل الخروج</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <div class="container">
            <!-- رأس الصفحة -->
            <div class="page-header animate-slide-in-up">
                <a href="course.php?id=<?php echo $project['course_id']; ?>" class="btn btn-sm btn-outline">← العودة</a>
                <h1><?php echo htmlspecialchars($project['title']); ?></h1>
                <p><?php echo htmlspecialchars($project['course_name']); ?></p>
            </div>

            <!-- الرسائل -->
            <?php if (!empty($error)): ?>
            <div class="alert alert-error animate-slide-in-down">
                <span class="alert-icon">✕</span>
                <span><?php echo $error; ?></span>
            </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
            <div class="alert alert-success animate-slide-in-down">
                <span class="alert-icon">✓</span>
                <span><?php echo $success; ?></span>
            </div>
            <?php endif; ?>

<div class="project-layout-grid">
                <!-- تفاصيل المشروع -->
                <div>
                    <div class="section animate-slide-in-up">
                        <h2>تفاصيل المشروع</h2>
                        <div class="card">
                            <div class="card-body">
                                <h3>الوصف</h3>
                                <p><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                                
                                <?php if (!empty($project['instructions'])): ?>
                                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-light);">
                                    <h3>التعليمات</h3>
                                    <p><?php echo nl2br(htmlspecialchars($project['instructions'])); ?></p>
                                </div>
                                <?php endif; ?>

                                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-light);">
                                    <h3>معلومات المشروع</h3>
                                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                                        <div>
                                            <p style="color: var(--gray); margin-bottom: 0.25rem;">الموعد النهائي</p>
                                            <p style="font-weight: 600;"><?php echo formatDate($project['due_date']); ?></p>
                                        </div>
                                        <div>
                                            <p style="color: var(--gray); margin-bottom: 0.25rem;">الحالة</p>
                                            <p style="font-weight: 600;">
                                                <span class="badge badge-primary">
                                                    <?php 
                                                    $status_text = [
                                                        'draft' => 'مسودة',
                                                        'published' => 'مفتوح',
                                                        'closed' => 'مغلق',
                                                        'grading' => 'قيد التقييم',
                                                        'completed' => 'مكتمل'
                                                    ];
                                                    echo $status_text[$project['status']] ?? $project['status'];
                                                    ?>
                                                </span>
                                            </p>
                                        </div>
                                        <div>
                                            <p style="color: var(--gray); margin-bottom: 0.25rem;">حد أقصى لحجم الملف</p>
                                            <p style="font-weight: 600;"><?php echo formatFileSize($project['max_file_size']); ?></p>
                                        </div>
                                        <div>
                                            <p style="color: var(--gray); margin-bottom: 0.25rem;">الصيغ المدعومة</p>
                                            <p style="font-weight: 600; font-size: 0.875rem;"><?php echo htmlspecialchars($project['allowed_extensions']); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- الملاحظات والتقييم -->
                    <?php if ($feedback): ?>
                    <div class="section animate-slide-in-up">
                        <h2>التقييم والملاحظات</h2>
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3 class="card-title">من: <?php echo htmlspecialchars($feedback['teacher_name']); ?></h3>
                                    <p class="card-subtitle"><?php echo formatDate($feedback['created_at']); ?></p>
                                </div>
                                <?php if ($feedback['grade']): ?>
                                <div style="text-align: center;">
                                    <p style="font-size: 2rem; font-weight: 700; color: var(--primary); margin: 0;">
                                        <?php echo $feedback['grade']; ?>
                                    </p>
                                    <p style="color: var(--gray); margin: 0;">/ <?php echo $feedback['max_grade']; ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <p><?php echo nl2br(htmlspecialchars($feedback['comments'])); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- رفع الملف -->
                <div>
                    <div class="section animate-slide-in-up">
                        <h2>التسليم</h2>
                        
                        <?php if ($submission): ?>
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">تسليم موجود</h3>
                            </div>
                            <div class="card-body">
                                <p style="margin-bottom: 1rem;">
                                    <strong>الملف:</strong> 
                                    <!-- رابط تنزيل للطالب نفسه -->
                                    <a href="<?php echo SITE_URL . 'download.php?id=' . $submission['id']; ?>" download="<?php echo htmlspecialchars($submission['file_name']); ?>">
                                        <?php echo htmlspecialchars($submission['file_name']); ?>
                                    </a>
                                </p>
                                <p style="margin-bottom: 1rem;">
                                    <strong>الحجم:</strong> <?php echo formatFileSize($submission['file_size']); ?>
                                </p>
                                <p style="margin-bottom: 1rem;">
                                    <strong>تاريخ التسليم:</strong> <?php echo formatDate($submission['submission_date']); ?>
                                </p>
                                <p style="margin-bottom: 1rem;">
                                    <strong>الحالة:</strong>
                                    <span class="badge badge-primary">
                                        <?php 
                                        $status_text = [
                                            'submitted' => 'تم التسليم',
                                            'reviewed' => 'تم المراجعة',
                                            'graded' => 'تم التقييم',
                                            'returned' => 'تم الإرجاع'
                                        ];
                                        echo $status_text[$submission['status']] ?? $submission['status'];
                                        ?>
                                    </span>
                                </p>
                                <?php if ($submission['is_late']): ?>
                                <p style="color: var(--error); margin-bottom: 1rem;">
                                    ⚠️ تسليم متأخر
                                </p>
                                <?php endif; ?>
                                <p style="color: var(--gray); font-size: 0.875rem;">
                                    الإصدار: <?php echo $submission['version']; ?>
                                </p>
                            </div>
                        </div>

                        <div class="card" style="margin-top: 1.5rem;">
                            <div class="card-header">
                                <h3 class="card-title">تحديث التسليم</h3>
                            </div>
                            <form method="POST" enctype="multipart/form-data" class="card-body">
                                <div class="form-group">
                                    <label for="project_file">اختر ملفاً جديداً</label>
                                    <input
                                        type="file"
                                        id="project_file"
                                        name="project_file"
                                        required
                                        accept=".pdf,.doc,.docx,.zip,.rar,.txt,.pptx,.xlsx,.jpg,.png,.jpeg,.gif"
                                    >
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                                    تحديث التسليم
                                </button>
                            </form>
                        </div>
                        <?php else: ?>
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">لم تسلم هذا المشروع بعد</h3>
                            </div>
                            <form method="POST" enctype="multipart/form-data" class="card-body">
                                <div class="form-group">
                                    <label for="project_file">اختر ملفاً</label>
                                    <input
                                        type="file"
                                        id="project_file"
                                        name="project_file"
                                        required
                                        accept=".pdf,.doc,.docx,.zip,.rar,.txt,.pptx,.xlsx,.jpg,.png,.jpeg,.gif"
                                    >
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                                    رفع المشروع
                                </button>
                            </form>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- التذييل -->
    <footer class="footer">
        <div class="footer-content">
            <div class="container">
                <div class="footer-bottom">
                    <p>&copy; <?php echo date('Y'); ?> منصة المشاريع. جميع الحقوق محفوظة.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="<?php echo SITE_URL; ?>js/script.js"></script>
</body>
</html>
