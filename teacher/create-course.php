<?php
$page_title = 'إنشاء مقرر';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireRole('teacher');

$teacher_id = $_SESSION['user_id'];
$user = getUserById($teacher_id);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = isset($_POST['code']) ? trim($_POST['code']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $semester = isset($_POST['semester']) ? trim($_POST['semester']) : '';
    $academic_year = isset($_POST['academic_year']) ? trim($_POST['academic_year']) : '';

    if (empty($code) || empty($name) || empty($description) || empty($semester) || empty($academic_year)) {
        $error = 'يرجى ملء جميع الحقول المطلوبة';
    } else {
$course_id = createCourse($name, $code, $description, $teacher_id, $semester, $academic_year);
        
        if ($course_id) {
            $success = 'تم إنشاء المقرر بنجاح!';
            header('Refresh: 2; url=courses.php');
        } else {
            $error = 'حدث خطأ في إنشاء المقرر';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - إنشاء مقرر</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
</head>
<body>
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
                <a href="<?php echo SITE_URL; ?>teacher/courses.php" class="nav-link">مقرراتي</a>
                <a href="<?php echo SITE_URL; ?>teacher/submissions.php" class="nav-link">التسليمات</a>
                
                <div class="nav-user">
                    <span class="user-name"><?php echo sanitize($user['full_name']); ?></span>
                    <a href="<?php echo SITE_URL; ?>logout.php" class="btn btn-sm btn-outline">تسجيل الخروج</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <div class="container" style="max-width: 600px;">
            <!-- رأس الصفحة -->
            <div class="page-header animate-slide-in-up">
                <a href="courses.php" class="btn btn-sm btn-outline">← العودة</a>
                <h1>إنشاء مقرر جديد</h1>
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

            <!-- النموذج -->
            <div class="section animate-slide-in-up">
                <div class="card">
                    <form method="POST" class="card-body">
                        <div class="form-group">
                            <label for="code">رمز المقرر</label>
                            <input
                                type="text"
                                id="code"
                                name="code"
                                required
                                placeholder="مثال: CS101"
                            >
                        </div>

                        <div class="form-group">
                            <label for="name">اسم المقرر</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                required
                                placeholder="اسم المقرر"
                            >
                        </div>

                        <div class="form-group">
                            <label for="description">الوصف</label>
                            <textarea
                                id="description"
                                name="description"
                                required
                                placeholder="وصف المقرر"
                                rows="4"
                            ></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="semester">الفصل الدراسي</label>
                                <select id="semester" name="semester" required>
                                    <option value="">اختر الفصل</option>
                                    <option value="الفصل الأول">الفصل الأول</option>
                                    <option value="الفصل الثاني">الفصل الثاني</option>
                                    <option value="الفصل الصيفي">الفصل الصيفي</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="academic_year">السنة الأكاديمية</label>
                                <input
                                    type="text"
                                    id="academic_year"
                                    name="academic_year"
                                    required
                                    placeholder="مثال: 2024-2025"
                                >
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                            إنشاء المقرر
                        </button>
                    </form>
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
