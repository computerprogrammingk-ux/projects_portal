<?php
$page_title = 'مشاريع المقرر';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireRole('student');

$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$student_id = $_SESSION['user_id'];
$user = getUserById($student_id);

$course = getCourseById($course_id);
if (!$course) {
    header('Location: courses.php');
    exit;
}

// التحقق من تسجيل الطالب في المقرر
global $conn;
$check = $conn->query("SELECT * FROM course_enrollments WHERE course_id = $course_id AND student_id = $student_id");
if ($check->num_rows === 0) {
    header('Location: courses.php');
    exit;
}

$projects = getCourseProjects($course_id);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - <?php echo htmlspecialchars($course['name']); ?></title>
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
                <a href="courses.php" class="btn btn-sm btn-outline">← العودة</a>
                <h1><?php echo htmlspecialchars($course['name']); ?></h1>
                <p><?php echo htmlspecialchars($course['code']); ?> - <?php echo htmlspecialchars($course['teacher_name']); ?></p>
            </div>

            <!-- معلومات المقرر -->
            <div class="section animate-slide-in-up">
                <div class="card">
                    <div class="card-body">
                        <h3>وصف المقرر</h3>
                        <p><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
                        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--gray-light);">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">الفصل الدراسي</p>
                                    <p style="font-weight: 600;"><?php echo htmlspecialchars($course['semester']); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">السنة الأكاديمية</p>
                                    <p style="font-weight: 600;"><?php echo htmlspecialchars($course['academic_year']); ?></p>
                                </div>
                                <div>
                                    <p style="color: var(--gray); margin-bottom: 0.25rem;">المدرس</p>
                                    <p style="font-weight: 600;"><?php echo htmlspecialchars($course['teacher_name']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- المشاريع -->
            <div class="section animate-slide-in-up">
                <h2>المشاريع</h2>
                <?php if (count($projects) > 0): ?>
                <div style="display: grid; gap: 1.5rem;">
                    <?php foreach ($projects as $project): ?>
                        <?php $submission = getStudentSubmission($project['id'], $student_id); ?>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p class="card-subtitle">الموعد النهائي: <?php echo formatDate($project['due_date']); ?></p>
                            </div>
                            <span class="badge badge-primary">
                                <?php echo $submission ? 'مسلم' : 'لم يسلم'; ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <p><?php echo nl2br(htmlspecialchars(substr($project['description'], 0, 200))); ?>...</p>
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--gray-light);">
                                <p style="color: var(--gray); font-size: 0.875rem;">
                                    <strong>الوقت المتبقي:</strong> <?php echo getTimeRemaining($project['due_date']); ?>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="project.php?id=<?php echo $project['id']; ?>" class="btn btn-primary btn-sm">
                                عرض التفاصيل
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <p>لا توجد مشاريع في هذا المقرر حتى الآن</p>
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
