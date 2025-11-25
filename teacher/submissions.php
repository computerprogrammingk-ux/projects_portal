<?php
$page_title = 'التسليمات';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireRole('teacher');

$teacher_id = $_SESSION['user_id'];
$user = getUserById($teacher_id);

// الحصول على جميع تسليمات المدرس
global $conn;
$query = "SELECT s.*, p.title as project_title, c.name as course_name, u.full_name as student_name, f.grade
          FROM submissions s
          JOIN projects p ON s.project_id = p.id
          JOIN courses c ON p.course_id = c.id
          JOIN users u ON s.student_id = u.id
          LEFT JOIN feedback f ON s.id = f.submission_id
          WHERE c.teacher_id = $teacher_id
          ORDER BY s.submission_date DESC";

$result = $conn->query($query);
$submissions = $result->fetch_all(MYSQLI_ASSOC);

// التصفية
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$filtered_submissions = $submissions;

if ($filter === 'graded') {
    $filtered_submissions = array_filter($submissions, function($s) {
        return !is_null($s['grade']);
    });
} elseif ($filter === 'ungraded') {
    $filtered_submissions = array_filter($submissions, function($s) {
        return is_null($s['grade']);
    });
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - التسليمات</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
</head>
<body>
    <!-- الرأس -->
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
                <h1>التسليمات</h1>
                <p>جميع تسليمات الطلاب</p>
            </div>

            <!-- التصفية -->
            <div class="section animate-slide-in-up">
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="?filter=all" class="btn <?php echo $filter === 'all' ? 'btn-primary' : 'btn-outline'; ?> btn-sm">
                        جميع التسليمات (<?php echo count($submissions); ?>)
                    </a>
                    <a href="?filter=graded" class="btn <?php echo $filter === 'graded' ? 'btn-primary' : 'btn-outline'; ?> btn-sm">
                        المقيمة (<?php echo count(array_filter($submissions, function($s) { return !is_null($s['grade']); })); ?>)
                    </a>
                    <a href="?filter=ungraded" class="btn <?php echo $filter === 'ungraded' ? 'btn-primary' : 'btn-outline'; ?> btn-sm">
                        غير المقيمة (<?php echo count(array_filter($submissions, function($s) { return is_null($s['grade']); })); ?>)
                    </a>
                </div>
            </div>

            <!-- التسليمات -->
            <div class="section animate-slide-in-up">
                <?php if (count($filtered_submissions) > 0): ?>
                <div style="display: grid; gap: 1.5rem;">
                    <?php foreach ($filtered_submissions as $submission): ?>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title"><?php echo htmlspecialchars($submission['project_title']); ?></h3>
                                <p class="card-subtitle">
                                    <?php echo htmlspecialchars($submission['student_name']); ?> - 
                                    <?php echo htmlspecialchars($submission['course_name']); ?>
                                </p>
                            </div>
                            <div style="text-align: center;">
                                <?php if (!is_null($submission['grade'])): ?>
                                <p style="font-size: 1.5rem; font-weight: 700; color: var(--primary); margin: 0;">
                                    <?php echo $submission['grade']; ?>
                                </p>
                                <span class="badge badge-success">مقيم</span>
                                <?php else: ?>
                                <span class="badge badge-warning">في الانتظار</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card-body">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">الملف</p>
                                    <p style="font-weight: 600; word-break: break-all; font-size: 0.875rem;">
                                        <?php echo htmlspecialchars($submission['file_name']); ?>
                                    </p>
                                </div>
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">تاريخ التسليم</p>
                                    <p style="font-weight: 600;"><?php echo formatDate($submission['submission_date']); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">الحجم</p>
                                    <p style="font-weight: 600;"><?php echo formatFileSize($submission['file_size']); ?></p>
                                </div>
                            </div>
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
                    <p>لا توجد تسليمات</p>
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
