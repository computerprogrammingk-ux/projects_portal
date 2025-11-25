<?php
// ==================================================
// == ملف عرض المقررات الخاصة بالمدرس
// ==================================================

// يتطلب ملفات الإعدادات والدوال
$page_title = 'مقرراتي';
require_once '../includes/config.php';
require_once '../includes/functions.php';

// التحقق من أن المستخدم هو مدرس
requireRole('teacher');

// جلب بيانات المدرس والمقررات الخاصة به
$teacher_id = $_SESSION['user_id'];
$user = getUserById($teacher_id);
$role = $user['role'] ?? null; // ✅ إضافة هذا السطر لحل مشكلة Undefined variable $role
$courses = getCoursesByTeacher($teacher_id);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - <?php echo $page_title; ?></title>
    <style>
         .logo-text {
          background: linear-gradient(135deg, var(--primary), var(--secondary));
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
          background-clip: text;
        }
    </style>
    <!-- رابط ملف التنسيقات الرئيسي -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
</head>
<body>

    <!-- الرأس -->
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


    <!-- ======================= -->
    <!-- ====== المحتوى الرئيسي ====== -->
    <!-- ======================= -->
    <main class="main-content">
        <div class="container">
    
            <a href="<?php echo SITE_URL; ?>dashboard.php" class="btn btn-sm btn-outline">← العودة</a>

            <!-- رأس الصفحة -->
            <div class="page-header animate-slide-in-up">
                <h1><?php echo $page_title; ?></h1>
                <p>هنا يمكنك عرض وإدارة جميع المقررات التي تقوم بتدريسها.</p>
            </div>

            <!-- قسم المقررات -->
            <div class="section animate-slide-in-up">
                <div class="section-header">
                    <h2>قائمة المقررات (<?php echo count($courses); ?>)</h2>
                    <a href="create-course.php" class="btn btn-primary">
                        <span class="btn-icon">+</span> مقرر جديد
                    </a>
                </div>

                <?php if (count($courses) > 0): ?>
                    <div class="grid-layout">
                        <?php foreach ($courses as $course): ?>
                            <?php $stats = getCourseStats($course['id']); ?>
                            <div class="card course-card">
                                <div class="card-body">
                                    <h3 class="card-title">
                                        <a href="manage_course.php?id=<?php echo $course['id']; ?>">
                                            <?php echo htmlspecialchars($course['name']); ?>
                                        </a>
                                    </h3>
                                    <p class="card-subtitle">
                                        <?php echo htmlspecialchars($course['code']); ?> | <?php echo htmlspecialchars($course['semester']); ?>
                                    </p>
                                    <p class="card-description">
                                        <?php echo htmlspecialchars(substr($course['description'], 0, 100)); ?>...
                                    </p>
                                    
                                    <div class="course-stats">
                                        <div class="stat-item"><span>الطلاب:</span> <strong><?php echo $stats['students']; ?></strong></div>
                                        <div class="stat-item"><span>المشاريع:</span> <strong><?php echo $stats['projects']; ?></strong></div>
                                        <div class="stat-item"><span>التسليمات:</span> <strong><?php echo $stats['submissions']; ?></strong></div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <a href="manage_course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">إدارة المقرر</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📚</div>
                        <h3>لم تقم بإنشاء أي مقررات بعد</h3>
                        <p>انقر على زر "مقرر جديد" للبدء في إضافة أول مقرر دراسي لك.</p>
                        <a href="create-course.php" class="btn btn-primary" style="margin-top: 1rem;">+ مقرر جديد</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- ======================= -->
    <!-- ====== التذييل (Footer) ====== -->
    <!-- ======================= -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> منصة المشاريع. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <!-- ملف الجافاسكريبت الرئيسي -->
    <script src="<?php echo SITE_URL; ?>js/script.js"></script>

    <!-- كود JavaScript المدمج -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menuToggle');
            const navMenu = document.getElementById('navMenu');

            if (menuToggle && navMenu) {
                menuToggle.addEventListener('click', function() {
                    navMenu.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>
