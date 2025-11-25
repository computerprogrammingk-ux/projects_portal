<?php
$page_title = 'إدارة المقرر';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireRole('teacher');

$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$teacher_id = $_SESSION['user_id'];
$user = getUserById($teacher_id);

$course = getCourseById($course_id);
if (!$course || $course['teacher_id'] != $teacher_id) {
    header('Location: courses.php');
    exit;
}

$projects = getCourseProjects($course_id);
$students = getCourseStudents($course_id);
$stats = getCourseStats($course_id);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - إدارة المقرر</title>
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
        <div class="container">
            <!-- رأس الصفحة -->
            <div class="page-header animate-slide-in-up">
                <a href="courses.php" class="btn btn-sm btn-outline">← العودة</a>
                <h1><?php echo htmlspecialchars($course['name']); ?></h1>
                <p><?php echo htmlspecialchars($course['code']); ?> - <?php echo htmlspecialchars($course['semester']); ?></p>
            </div>

            <!-- الإحصائيات -->
            <div class="stats-grid animate-slide-in-up">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['students']; ?></h3>
                        <p>الطلاب</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['projects']; ?></h3>
                        <p>المشاريع</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📤</div>
                    <div class="stat-info">
                        <h3><?php echo $stats['submissions']; ?></h3>
                        <p>التسليمات</p>
                    </div>
                </div>
            </div>

            <!-- المشاريع -->
            <div class="section animate-slide-in-up">
                <div class="section-header">
                    <h2>المشاريع</h2>
                    <a href="create-project.php?course_id=<?php echo $course_id; ?>" class="btn btn-primary btn-sm">
                        + مشروع جديد
                    </a>
                </div>

                <?php if (count($projects) > 0): ?>
                <div style="display: grid; gap: 1.5rem;">
                    <?php foreach ($projects as $project): ?>
                        <?php $project_stats = getProjectStats($project['id']); ?>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p class="card-subtitle">الموعد: <?php echo formatDate($project['due_date']); ?></p>
                            </div>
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
                        </div>
                        <div class="card-body">
                            <p><?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?>...</p>
                            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--gray-light);">
                                <p style="margin: 0.5rem 0; font-size: 0.875rem;">
                                    <strong>التسليمات:</strong> <?php echo $project_stats['submissions']; ?> | 
                                    <strong>المقيمة:</strong> <?php echo $project_stats['graded']; ?>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="project.php?id=<?php echo $project['id']; ?>" class="btn btn-primary btn-sm">
                                عرض التسليمات
                            </a>
                            <a href="edit-project.php?id=<?php echo $project['id']; ?>" class="btn btn-outline btn-sm">
                                تعديل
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

            <!-- الطلاب -->
            <div class="section animate-slide-in-up">
                <h2>الطلاب المسجلون</h2>
                <?php if (count($students) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>البريد الإلكتروني</th>
                                <th>اسم المستخدم</th>
                                <th>القسم</th>
                                <th>تاريخ التسجيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td><?php echo htmlspecialchars($student['username']); ?></td>
                                <td><?php echo htmlspecialchars($student['department'] ?? '-'); ?></td>
                                <td><?php echo formatDate($student['created_at']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <p>لا يوجد طلاب مسجلون في هذا المقرر</p>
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
