<?php
$page_title = 'لوحة التحكم';
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);
$role = $_SESSION['role'];

// الحصول على الإحصائيات
if ($role === 'student') {
    $stats = getStudentStats($user_id);
    $courses = getStudentCourses($user_id);
} else {
    $courses = getCoursesByTeacher($user_id);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - لوحة التحكم</title>
    
    <style>
        /* ===== متغيرات CSS ===== */
        :root {
          --primary: #6366f1;
          --primary-dark: #4f46e5;
          --primary-light: #818cf8;
          --secondary: #ec4899;
          --success: #10b981;
          --warning: #f59e0b;
          --error: #ef4444;
          --info: #3b82f6;
          --dark: #1f2937;
          --gray: #6b7280;
          --gray-light: #d1d5db;
          --gray-lighter: #f3f4f6;
          --light: #f9fafb;
          --white: #ffffff;
          --border-radius: 0.5rem;
          --transition: all 0.3s ease;
        }

        /* ===== إعادة تعيين عام ===== */
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
        }

        html {
          scroll-behavior: smooth;
        }

        body {
          font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
          background-color: var(--light);
          color: var(--dark);
          line-height: 1.6;
          direction: rtl;
        }

        /* ===== الحاوية ===== */
        .container {
          width: 100%;
          max-width: 1200px;
          margin: 0 auto;
          padding: 0 1.5rem;
        }

        /* ===== الرأس ===== */
        .header {
          background-color: var(--white);
          box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
          position: sticky;
          top: 0;
          z-index: 100;
        }

        .header .container {
          padding: 1rem 1.5rem;
          display: flex;
          justify-content: space-between;
          align-items: center;
          gap: 1.5rem;
        }

        .logo {
          display: flex;
          align-items: center;
          gap: 0.75rem;
          font-size: 1.5rem;
          font-weight: 700;
          color: var(--primary);
          text-decoration: none;
          flex-shrink: 0;
        }

        .logo-icon {
          font-size: 2rem;
        }

        .logo-text {
          background: linear-gradient(135deg, var(--primary), var(--secondary));
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
          background-clip: text;
        }

        .nav {
          display: flex;
          align-items: center;
          gap: 1.5rem;
          width: 100%;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-user {
          display: flex;
          align-items: center;
          gap: 1rem;
          margin-right: auto;
        }

        .nav-link {
          color: var(--dark);
          font-weight: 500;
          text-decoration: none;
        }

        .menu-toggle {
          display: none;
          background: none;
          border: none;
          cursor: pointer;
          padding: 0.5rem;
          font-size: 1.5rem;
          z-index: 1001;
        }

        .hamburger {
            display: flex;
            flex-direction: column;
            gap: 4px;
            width: 24px;
            height: 24px;
            justify-content: center;
        }

        .hamburger span {
            display: block;
            height: 3px;
            width: 100%;
            background-color: var(--dark);
            border-radius: 3px;
        }

        /* ===== الأزرار ===== */
        .btn {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          padding: 0.75rem 1.5rem;
          font-size: 1rem;
          font-weight: 600;
          border: none;
          border-radius: var(--border-radius);
          cursor: pointer;
          text-decoration: none;
          gap: 0.5rem;
        }

        .btn-primary {
          background-color: var(--primary);
          color: var(--white);
        }

        .btn-outline {
          background-color: transparent;
          border: 2px solid var(--primary);
          color: var(--primary);
        }

        .btn-sm {
          padding: 0.5rem 1rem;
          font-size: 0.875rem;
        }

        /* ===== المحتوى الرئيسي ===== */
        .main-content {
          min-height: calc(100vh - 200px);
          padding: 2rem 0;
        }

        .page-header {
          margin-bottom: 2rem;
        }

        .page-header h1 {
          font-size: 2.25rem;
          margin-bottom: 0.5rem;
        }

        .page-header p {
          color: var(--gray);
          font-size: 1.125rem;
        }

        .stats-grid {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
          gap: 1.5rem;
          margin-bottom: 2rem;
        }

        .stat-card {
          background-color: var(--white);
          border-radius: var(--border-radius);
          padding: 1.5rem;
          display: flex;
          align-items: center;
          gap: 1.5rem;
          box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
          font-size: 2.5rem;
          flex-shrink: 0;
        }

        .stat-info h3 {
          font-size: 1.875rem;
          margin-bottom: 0.25rem;
          color: var(--primary);
        }

        .stat-info p {
          color: var(--gray);
          margin: 0;
        }

        .section {
          margin-bottom: 2rem;
        }

        .section-header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          margin-bottom: 1.5rem;
          gap: 1rem;
          flex-wrap: wrap;
        }

        .section-header h2 {
          font-size: 1.5rem;
          margin: 0;
        }

        .card {
          background-color: var(--white);
          border-radius: var(--border-radius);
          padding: 1.5rem;
          box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card-header {
          margin-bottom: 1rem;
        }

        .card-title {
          font-size: 1.125rem;
          font-weight: 600;
        }

        .card-subtitle {
          color: var(--gray);
          font-size: 0.875rem;
        }

        .card-body {
          margin-bottom: 1rem;
        }

        .card-footer {
          display: flex;
          gap: 0.5rem;
          justify-content: flex-end;
        }

        .badge {
          display: inline-block;
          padding: 0.25rem 0.75rem;
          border-radius: 9999px;
          font-size: 0.875rem;
          font-weight: 600;
        }

        .badge-primary {
          background-color: rgba(99, 102, 241, 0.1);
          color: var(--primary);
        }

        .empty-state {
          text-align: center;
          padding: 3rem 1.5rem;
          color: var(--gray);
          background-color: var(--white);
          border-radius: var(--border-radius);
        }
        
        .footer {
          background: linear-gradient(135deg, var(--dark), #111827);
          color: var(--light);
          padding: 2rem 0;
          margin-top: 2rem;
        }

        .footer-content {
          padding: 2rem 0;
        }

        .footer-grid {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
          gap: 2rem;
          margin-bottom: 2rem;
        }

        .footer-section h3,
        .footer-section h4 {
          color: var(--white);
          margin-bottom: 1rem;
        }

        .footer-section p {
          color: var(--gray-light);
        }

        .footer-section ul {
          list-style: none;
        }

        .footer-section ul li {
          margin-bottom: 0.5rem;
        }

        .footer-section ul li a {
          color: var(--gray-light);
          text-decoration: none;
        }

        .footer-bottom {
          padding-top: 2rem;
          border-top: 1px solid rgba(255, 255, 255, 0.1);
          text-align: center;
          color: var(--gray-light);
        }

        /* ===== الاستجابة ===== */
        @media (max-width: 768px) {
          .header .container {
            position: relative;
          }

          .menu-toggle {
            display: flex;
          }

          .nav {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            flex-direction: column;
            background-color: var(--white);
            padding: 1rem;
            gap: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            z-index: 1000;
          }

          .nav.active {
            display: flex;
          }
          
          .nav-links {
            flex-direction: column;
            width: 100%;
            gap: 1rem;
          }

          .nav-link {
            width: 100%;
            text-align: center;
            padding: 0.5rem;
          }

          .nav-user {
            margin-right: 0;
            flex-direction: column;
            gap: 1rem;
            border-top: 1px solid var(--gray-light);
            padding-top: 1rem;
            width: 100%;
          }
        }
        
.auth-logo {
    display: block;         /* يجعله يأخذ سطراً كاملاً ويسمح بالتوسيط */
    max-width: 120px;       /* تحديد أقصى عرض للشعار (يمكنك تغييره) */
    height: auto;           /* يحافظ على أبعاد الصورة الأصلية */
    margin: 0 auto 1.5rem;  /* يوسط الشعار أفقياً ويضيف مسافة سفلية */
}
    </style>
</head>
<body>
    <!-- الرأس -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <div class="auth-header">
    <!-- بداية: إضافة الشعار -->
    <img src="<?php echo SITE_URL; ?>images/tabuk.png" alt="شعار بوابة المشاريع" class="auth-logo">
    <!-- نهاية: إضافة الشعار -->
    

</div>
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
                <div class="nav-links">
                    <a href="<?php echo SITE_URL; ?>dashboard.php" class="nav-link">لوحة التحكم</a>
                    
                    <?php if ($role === 'student'): ?>
                        <a href="<?php echo SITE_URL; ?>student/courses.php" class="nav-link">مقرراتي</a>
                        <a href="<?php echo SITE_URL; ?>student/submissions.php" class="nav-link">تسليماتي</a>
                    <?php elseif ($role === 'teacher'): ?>
                        <a href="<?php echo SITE_URL; ?>teacher/courses.php" class="nav-link">مقرراتي</a>
                        <a href="<?php echo SITE_URL; ?>teacher/submissions.php" class="nav-link">التسليمات</a>
                    <?php endif; ?>
                </div>
                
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
                <h1>مرحباً، <?php echo sanitize($user['full_name']); ?>! 👋</h1>
                <p><?php echo $role === 'student' ? 'لوحة تحكم الطالب' : 'لوحة تحكم المدرس'; ?></p>
            </div>

            <!-- الإحصائيات -->
            <?php if ($role === 'student'): ?>
            <div class="stats-grid animate-slide-in-up">
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['courses']; ?></h3>
                        <p>المقررات المسجلة</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📤</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['submissions']; ?></h3>
                        <p>التسليمات</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✓</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['graded']; ?></h3>
                        <p>المقيمة</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['avg_grade']; ?></h3>
                        <p>المعدل</p>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="stats-grid animate-slide-in-up">
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-info">
                        <h3><?php echo count($courses); ?></h3>
                        <p>المقررات</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3><?php 
                            $total_students = 0;
                            foreach ($courses as $course) {
                                $stats = getCourseStats($course['id']);
                                $total_students += $stats['students'];
                            }
                            echo $total_students;
                        ?></h3>
                        <p>الطلاب</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <div class="stat-info">
                        <h3><?php 
                            $total_projects = 0;
                            foreach ($courses as $course) {
                                $stats = getCourseStats($course['id']);
                                $total_projects += $stats['projects'];
                            }
                            echo $total_projects;
                        ?></h3>
                        <p>المشاريع</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📤</div>
                    <div class="stat-info">
                        <h3><?php 
                            $total_submissions = 0;
                            foreach ($courses as $course) {
                                $stats = getCourseStats($course['id']);
                                $total_submissions += $stats['submissions'];
                            }
                            echo $total_submissions;
                        ?></h3>
                        <p>التسليمات</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- المقررات -->
            <div class="section animate-slide-in-up">
                <div class="section-header">
                    <h2>المقررات</h2>
                    <?php if ($role === 'teacher'): ?>
                    <a href="<?php echo SITE_URL; ?>teacher/create-course.php" class="btn btn-primary btn-sm">
                        + مقرر جديد
                    </a>
                    <?php endif; ?>
                </div>

                <?php if (count($courses) > 0): ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
                    <?php foreach ($courses as $course): ?>
                        <?php $course_stats = getCourseStats($course['id']); ?>
                    <div class="card animate-slide-in-up">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title"><?php echo htmlspecialchars($course['name']); ?></h3>
                                <p class="card-subtitle"><?php echo htmlspecialchars($course['code']); ?></p>
                            </div>
                        </div>
                        <div class="card-body">
                            <p><?php echo htmlspecialchars(substr($course['description'], 0, 80)); ?>...</p>
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--gray-light);">
                                <p style="margin: 0.5rem 0; font-size: 0.875rem;">
                                    <strong>الفصل:</strong> <?php echo htmlspecialchars($course['semester']); ?>
                                </p>
                                <?php if ($role === 'teacher'): ?>
                                <p style="margin: 0.5rem 0; font-size: 0.875rem;">
                                    <strong>الطلاب:</strong> <?php echo $course_stats['students']; ?>
                                </p>
                                <p style="margin: 0.5rem 0; font-size: 0.875rem;">
                                    <strong>المشاريع:</strong> <?php echo $course_stats['projects']; ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-footer">
                            <?php if ($role === 'student'): ?>
                            <a href="<?php echo SITE_URL; ?>student/course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">
                                عرض المشاريع
                            </a>
                            <?php else: ?>
                            <a href="<?php echo SITE_URL; ?>teacher/course.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">
                                إدارة المقرر
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <p>لا توجد مقررات حالياً</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- الملف الشخصي -->
            <div class="section animate-slide-in-up">
                <h2>معلومات الملف الشخصي</h2>
                <div class="card">
                    <div class="card-body">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                            <div>
                                <p style="color: var(--gray); margin-bottom: 0.25rem;">الاسم الكامل</p>
                                <p style="font-weight: 600;"><?php echo htmlspecialchars($user['full_name']); ?></p>
                            </div>
                            <div>
                                <p style="color: var(--gray); margin-bottom: 0.25rem;">البريد الإلكتروني</p>
                                <p style="font-weight: 600;"><?php echo htmlspecialchars($user['email']); ?></p>
                            </div>
                            <div>
                                <p style="color: var(--gray); margin-bottom: 0.25rem;">اسم المستخدم</p>
                                <p style="font-weight: 600;"><?php echo htmlspecialchars($user['username']); ?></p>
                            </div>
                            <div>
                                <p style="color: var(--gray); margin-bottom: 0.25rem;">الدور</p>
                                <p style="font-weight: 600;">
                                    <span class="badge badge-primary">
                                        <?php echo $role === 'student' ? 'طالب' : 'مدرس'; ?>
                                    </span>
                                </p>
                            </div>
                            <?php if (!empty($user['phone'])): ?>
                            <div>
                                <p style="color: var(--gray); margin-bottom: 0.25rem;">رقم الهاتف</p>
                                <p style="font-weight: 600;"><?php echo htmlspecialchars($user['phone']); ?></p>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($user['department'])): ?>
                            <div>
                                <p style="color: var(--gray); margin-bottom: 0.25rem;">القسم</p>
                                <p style="font-weight: 600;"><?php echo htmlspecialchars($user['department']); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- التذييل -->
    <footer class="footer">
        <div class="footer-content">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-section">
                        <h3>بوابة رفع مشاريع الطلاب</h3>
                        <p>منصة متكاملة لرفع مشاريع الطلاب والحصول على تقييمات من المدرسين.</p>
                    </div>
                    <div class="footer-section">
                        <h4>روابط سريعة</h4>
                        <ul>
                            <li><a href="<?php echo SITE_URL; ?>dashboard.php">لوحة التحكم</a></li>
                            <li><a href="<?php echo SITE_URL; ?>logout.php">تسجيل الخروج</a></li>
                        </ul>
                    </div>
                    <div class="footer-section">
                        <h4>تواصل معنا</h4>
                        <ul>
                            <li><a href="mailto:support@example.com">support@example.com</a></li>
                            <li><a href="tel:+966501234567">+966 50 123 4567</a></li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p>&copy; <?php echo date('Y'); ?> منصة المشاريع. جميع الحقوق محفوظة.</p>
                </div>
            </div>
        </div>
    </footer>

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
