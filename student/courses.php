<?php
$page_title = 'مقرراتي';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireRole('student');

$student_id = $_SESSION['user_id'];
$user = getUserById($student_id);
$courses = getStudentCourses($student_id);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - مقرراتي</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
</head>
<body>
    <!-- الرأس -->
    <   <!-- الرأس -->
    <header class="header">
        <div class="container">
                         <div class="auth-header">
    <!-- بداية: إضافة الشعار -->
    <img src="<?php echo SITE_URL; ?>images/tabuk.png" alt="شعار بوابة المشاريع" class="auth-logo">
    <!-- نهاية: إضافة الشعار -->
    

</div>
  <div class="logo">
               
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
        <div class="container">
            <!-- رأس الصفحة -->
            <div class="page-header animate-slide-in-up">
                <a href="<?php echo SITE_URL; ?>dashboard.php" class="btn btn-sm btn-outline">← العودة</a>
                <h1>مقرراتي</h1>
                <p>جميع المقررات المسجلة لديك</p>
            </div>

            <!-- المقررات -->
            <div class="section animate-slide-in-up">
                <?php if (count($courses) > 0): ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                    <?php foreach ($courses as $course): ?>
                        <?php $stats = getCourseStats($course['id']); ?>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title"><?php echo htmlspecialchars($course['name']); ?></h3>
                                <p class="card-subtitle"><?php echo htmlspecialchars($course['code']); ?></p>
                            </div>
                        </div>
                        <div class="card-body">
                            <p><?php echo htmlspecialchars(substr($course['description'], 0, 100)); ?>...</p>
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--gray-light);">
                                <p style="margin: 0.5rem 0; font-size: 0.875rem;">
                                    <strong>المدرس:</strong> <?php echo htmlspecialchars($course['teacher_name']); ?>
                                </p>
                                <p style="margin: 0.5rem 0; font-size: 0.875rem;">
                                    <strong>الفصل:</strong> <?php echo htmlspecialchars($course['semester']); ?>
                                </p>
                                <p style="margin: 0.5rem 0; font-size: 0.875rem;">
                                    <strong>المشاريع:</strong> <?php echo $stats['projects']; ?>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">
                                عرض المشاريع
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <p>لم تسجل في أي مقررات حتى الآن</p>
                </div>
                <?php endif; ?>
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
