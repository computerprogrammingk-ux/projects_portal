<?php
$page_title = 'تعديل المشروع';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireRole('teacher');

$teacher_id = $_SESSION['user_id'];
$user = getUserById($teacher_id);
$project_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $instructions = isset($_POST['instructions']) ? trim($_POST['instructions']) : '';
    $due_date = isset($_POST['due_date']) ? $_POST['due_date'] : '';
    $max_file_size = isset($_POST['max_file_size']) ? intval($_POST['max_file_size']) : 50;
    $allowed_extensions = isset($_POST['allowed_extensions']) ? trim($_POST['allowed_extensions']) : 'pdf,doc,docx,zip,rar';
    $status = isset($_POST['status']) ? trim($_POST['status']) : 'published';

    if (empty($title) || empty($description) || empty($due_date)) {
        $error = 'يرجى ملء جميع الحقول المطلوبة';
    } else {
        if (updateProject($project_id, $title, $description, $instructions, $due_date, $max_file_size, $allowed_extensions, $status)) {
            $success = 'تم تحديث المشروع بنجاح!';
            $project = getProjectById($project_id);
        } else {
            $error = 'حدث خطأ في تحديث المشروع';
        }
    }
}

// تحويل التاريخ إلى صيغة datetime-local
$due_date_formatted = date('Y-m-d\TH:i', strtotime($project['due_date']));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_TITLE; ?> - تعديل المشروع</title>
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
        <div class="container" style="max-width: 700px;">
            <!-- رأس الصفحة -->
            <div class="page-header animate-slide-in-up">
                <a href="course.php?id=<?php echo $project['course_id']; ?>" class="btn btn-sm btn-outline">← العودة</a>
                <h1>تعديل المشروع</h1>
                <p><?php echo htmlspecialchars($project['title']); ?></p>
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
                            <label for="title">عنوان المشروع</label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                required
                                placeholder="عنوان المشروع"
                                value="<?php echo htmlspecialchars($project['title']); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="description">الوصف</label>
                            <textarea
                                id="description"
                                name="description"
                                required
                                placeholder="وصف المشروع"
                                rows="4"
                            ><?php echo htmlspecialchars($project['description']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="instructions">التعليمات (اختياري)</label>
                            <textarea
                                id="instructions"
                                name="instructions"
                                placeholder="تعليمات المشروع"
                                rows="3"
                            ><?php echo htmlspecialchars($project['instructions'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="due_date">الموعد النهائي</label>
                                <input
                                    type="datetime-local"
                                    id="due_date"
                                    name="due_date"
                                    required
                                    value="<?php echo $due_date_formatted; ?>"
                                >
                            </div>

                            <div class="form-group">
                                <label for="status">الحالة</label>
                                <select id="status" name="status" required>
                                    <option value="draft" <?php echo $project['status'] === 'draft' ? 'selected' : ''; ?>>مسودة</option>
                                    <option value="published" <?php echo $project['status'] === 'published' ? 'selected' : ''; ?>>مفتوح</option>
                                    <option value="closed" <?php echo $project['status'] === 'closed' ? 'selected' : ''; ?>>مغلق</option>
                                    <option value="grading" <?php echo $project['status'] === 'grading' ? 'selected' : ''; ?>>قيد التقييم</option>
                                    <option value="completed" <?php echo $project['status'] === 'completed' ? 'selected' : ''; ?>>مكتمل</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="max_file_size">أقصى حجم ملف (ميجابايت)</label>
                                <input
                                    type="number"
                                    id="max_file_size"
                                    name="max_file_size"
                                    min="1"
                                    max="500"
                                    value="<?php echo $project['max_file_size']; ?>"
                                >
                            </div>

                            <div class="form-group">
                                <label for="allowed_extensions">الصيغ المدعومة</label>
                                <input
                                    type="text"
                                    id="allowed_extensions"
                                    name="allowed_extensions"
                                    placeholder="pdf,doc,docx,zip"
                                    value="<?php echo htmlspecialchars($project['allowed_extensions']); ?>"
                                >
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                            حفظ التعديلات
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
