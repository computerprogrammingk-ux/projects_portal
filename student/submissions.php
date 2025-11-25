<?php
$page_title = 'تسليماتي';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireRole('student');

$student_id = $_SESSION['user_id'];
$user = getUserById($student_id);

// الحصول على جميع تسليمات الطالب
global $conn;
$query = "SELECT s.*, p.title as project_title, c.name as course_name, f.grade, f.max_grade
          FROM submissions s
          JOIN projects p ON s.project_id = p.id
          JOIN courses c ON p.course_id = c.id
          LEFT JOIN feedback f ON s.id = f.submission_id
          WHERE s.student_id = $student_id
          ORDER BY s.submission_date DESC";

$result = $conn->query($query);
$submissions = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - تسليماتي</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
    <style>
        .auth-logo {
    display: block;         /* يجعله يأخذ سطراً كاملاً ويسمح بالتوسيط */
    max-width: 120px;       /* تحديد أقصى عرض للشعار (يمكنك تغييره) */
    height: auto;           /* يحافظ على أبعاد الصورة الأصلية */
    margin: 0 auto 1.5rem;  /* يوسط الشعار أفقياً ويضيف مسافة سفلية */
}

        .logo-text {
          background: linear-gradient(135deg, var(--primary), var(--secondary));
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
          background-clip: text;
        }

    </style>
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

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <div class="container">
            <!-- رأس الصفحة -->
            <div class="page-header animate-slide-in-up">
                <a href="<?php echo SITE_URL; ?>dashboard.php" class="btn btn-sm btn-outline">← العودة</a>
                <h1>تسليماتي</h1>
                <p>جميع المشاريع المسلمة</p>
            </div>

            <!-- التسليمات -->
            <div class="section animate-slide-in-up">
                <?php if (count($submissions) > 0): ?>
                <div style="display: grid; gap: 1.5rem;">
                    <?php foreach ($submissions as $submission): ?>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title"><?php echo htmlspecialchars($submission['project_title']); ?></h3>
                                <p class="card-subtitle"><?php echo htmlspecialchars($submission['course_name']); ?></p>
                            </div>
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
                        </div>

                        <div class="card-body">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">الملف</p>
                                    <p style="font-weight: 600; word-break: break-all;"><?php echo htmlspecialchars($submission['file_name']); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">الحجم</p>
                                    <p style="font-weight: 600;"><?php echo formatFileSize($submission['file_size']); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">تاريخ التسليم</p>
                                    <p style="font-weight: 600;"><?php echo formatDate($submission['submission_date']); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">الإصدار</p>
                                    <p style="font-weight: 600;"><?php echo $submission['version']; ?></p>
                                </div>
                            </div>

                            <?php if ($submission['is_late']): ?>
                            <div style="background-color: rgba(239, 68, 68, 0.1); padding: 0.75rem; border-radius: var(--border-radius); margin-bottom: 1rem;">
                                <p style="color: var(--error); margin: 0;">⚠️ تسليم متأخر</p>
                            </div>
                            <?php endif; ?>

                            <?php if ($submission['grade']): ?>
                            <div style="background-color: rgba(99, 102, 241, 0.1); padding: 0.75rem; border-radius: var(--border-radius);">
                                <p style="color: var(--gray); margin-bottom: 0.25rem;">التقييم</p>
                                <p style="font-weight: 600; color: var(--primary); font-size: 1.25rem;">
                                    <?php echo $submission['grade']; ?> / <?php echo $submission['max_grade']; ?>
                                </p>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="card-footer">
                            <a href="project.php?id=<?php echo $submission['project_id']; ?>" class="btn btn-primary btn-sm">
                                عرض التفاصيل
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <p>لم تسلم أي مشاريع حتى الآن</p>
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
