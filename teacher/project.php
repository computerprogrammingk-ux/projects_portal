<?php
$page_title = 'التسليمات والتقييم';
require_once '../includes/config.php';
require_once '../includes/functions.php';


requireRole('teacher');

$project_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$teacher_id = $_SESSION['user_id'];
$user = getUserById($teacher_id);

$project = getProjectById($project_id);
if (!$project) {
    header('Location: courses.php');
    exit;
}

// التحقق من أن المدرس هو مالك المقرر
global $conn;
$course_check = $conn->query("SELECT * FROM courses WHERE id = {$project['course_id']} AND teacher_id = $teacher_id");
if ($course_check->num_rows === 0) {
    header('Location: courses.php');
    exit;
}

$submissions = getProjectSubmissions($project_id);

$error = '';
$success = '';

// معالجة إضافة التقييم
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submission_id'])) {
    $submission_id = intval($_POST['submission_id']);
    $grade = isset($_POST['grade']) && $_POST['grade'] !== '' ? floatval($_POST['grade']) : null;
    $comments = isset($_POST['comments']) ? trim($_POST['comments']) : '';
    $is_final = isset($_POST['is_final']) ? 1 : 0;

    if (empty($comments) && is_null($grade)) {
        $error = 'يرجى إضافة درجة أو ملاحظات على الأقل.';
    } else {
        if (addFeedback($submission_id, $teacher_id, $grade, $comments, $is_final)) {
            $success = 'تم حفظ التقييم بنجاح!';
            $submissions = getProjectSubmissions($project_id); // إعادة تحميل البيانات
        } else {
            $error = 'حدث خطأ في حفظ التقييم';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(SITE_TITLE); ?> - التسليمات</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
</head>
<body>
    <!-- الرأس (يبقى كما هو) -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <span class="logo-icon">📚</span>
                <span class="logo-text">منصة المشاريع</span>
            </div>
            <button class="menu-toggle" id="menuToggle">
                <span class="hamburger"><span></span><span></span><span></span></span>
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
            <!-- رأس الصفحة والرسائل (تبقى كما هي) -->
            <div class="page-header animate-slide-in-up">
                <a href="course.php?id=<?php echo $project['course_id']; ?>" class="btn btn-sm btn-outline">→ العودة</a>
                <h1><?php echo htmlspecialchars($project['title']); ?></h1>
                <p><?php echo htmlspecialchars($project['course_name']); ?></p>
            </div>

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

            <!-- التسليمات -->
            <div class="section animate-slide-in-up">
                <h2>التسليمات (<?php echo count($submissions); ?>)</h2>
                
                <?php if (count($submissions) > 0): ?>
                <div style="display: grid; gap: 1.5rem;">
                    <?php foreach ($submissions as $submission): ?>
                    <div class="card" id="submission-<?php echo $submission['id']; ?>">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title"><?php echo htmlspecialchars($submission['student_name']); ?></h3>
                                
                                <!-- ======================================================== -->
                                <!-- ===== هذا هو السطر الذي تم تصحيحه بشكل نهائي ===== -->
                                <!-- ======================================================== -->
                                <p class="card-subtitle">
                                    الملف: 
<a href="<?php echo SITE_URL . 'download.php?id=' . $submission['id']; ?>">
    <?php echo htmlspecialchars($submission['file_name']); ?>
</a>

                                </p>
                            </div>
                            <div style="text-align: center;">
                                <span class="badge badge-primary">
                                    <?php 
                                    $status_text = [
                                        'submitted' => 'تم التسليم',
                                        'reviewed' => 'تم المراجعة',
                                        'graded' => 'تم التقييم',
                                    ];
                                    echo $status_text[$submission['status']] ?? ucfirst($submission['status']);
                                    ?>
                                </span>
                                <?php if (isset($submission['is_final']) && $submission['is_final']): ?>
                                <p style="color: var(--success); font-size: 0.875rem; margin-top: 0.5rem;">✓ تقييم نهائي</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- ... (بقية الكود يبقى كما هو) ... -->
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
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
                                <?php if ($submission['is_late']): ?>
                                <div>
                                    <p style="color: var(--error); margin-bottom: 0.25rem;">⚠️ متأخر</p>
                                    <p style="font-weight: 600; color: var(--error);">نعم</p>
                                </div>
                                <?php endif; ?>
                            </div>

                            <!-- نموذج التقييم -->
                            <form method="POST" action="#submission-<?php echo $submission['id']; ?>">
                                <input type="hidden" name="submission_id" value="<?php echo $submission['id']; ?>">
                                <!-- ... (بقية النموذج يبقى كما هو) ... -->
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="grade_<?php echo $submission['id']; ?>">الدرجة</label>
                                        <input type="number" id="grade_<?php echo $submission['id']; ?>" name="grade" min="0" max="100" step="0.5" placeholder="0-100" value="<?php echo $submission['grade'] ?? ''; ?>">
                                    </div>
                                    <div class="form-group" style="align-self: flex-end;">
                                        <label for="is_final_<?php echo $submission['id']; ?>" style="display: flex; align-items: center;">
                                            <input type="checkbox" id="is_final_<?php echo $submission['id']; ?>" name="is_final" <?php echo (isset($submission['is_final']) && $submission['is_final']) ? 'checked' : ''; ?> style="width: auto; margin-left: 0.5rem;">
                                            تقييم نهائي
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="comments_<?php echo $submission['id']; ?>">الملاحظات</label>
                                    <textarea id="comments_<?php echo $submission['id']; ?>" name="comments" placeholder="أضف ملاحظاتك وتقييمك" rows="4"><?php echo htmlspecialchars($submission['comments'] ?? ''); ?></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    حفظ التقييم
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <p>لا توجد تسليمات لهذا المشروع حتى الآن</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- التذييل (يبقى كما هو) -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> منصة المشاريع. جميع الحقوق محفوظة.</p>
        </div>
    </footer>
    <script src="<?php echo SITE_URL; ?>js/script.js"></script>
</body>
</html>
