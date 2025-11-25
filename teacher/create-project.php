<?php
$page_title = 'إنشاء مشروع';
require_once '../includes/config.php';
require_once '../includes/functions.php';

// التحقق من أن المستخدم هو معلم
requireRole('teacher');

// الحصول على بيانات المعلم والمقرر
$teacher_id = $_SESSION['user_id'];
$user = getUserById($teacher_id);
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;

// التحقق من أن المقرر موجود ويتبع للمعلم الحالي
$course = getCourseById($course_id);
if (!$course || $course['teacher_id'] != $teacher_id) {
    header('Location: courses.php');
    exit;
}

$error = '';
$success = '';

// معالجة بيانات النموذج عند الإرسال
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. قراءة البيانات من النموذج
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $instructions = isset($_POST['instructions']) ? trim($_POST['instructions']) : '';
    $due_date_raw = isset($_POST['due_date']) ? $_POST['due_date'] : '';
    
    // ملاحظة: المتغيرات التالية غير مستخدمة في دالة createProject الحالية
    // لكن يمكن إضافتها لاحقًا إذا تم تعديل الدالة
    // $max_file_size = isset($_POST['max_file_size']) ? intval($_POST['max_file_size']) : 50;
    // $allowed_extensions = isset($_POST['allowed_extensions']) ? trim($_POST['allowed_extensions']) : 'pdf,doc,docx,zip,rar';
    // $status = isset($_POST['status']) ? trim($_POST['status']) : 'published';

    // 2. التحقق من الحقول الإجبارية
    if (empty($title) || empty($description) || empty($due_date_raw)) {
        $error = 'يرجى ملء جميع الحقول المطلوبة (العنوان، الوصف، الموعد النهائي).';
    } else {
        // 3. تحويل تنسيق التاريخ ليتوافق مع قاعدة البيانات
        $due_date_formatted = '';
        try {
            $date = new DateTime($due_date_raw);
            $due_date_formatted = $date->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            $error = 'تنسيق التاريخ والوقت غير صالح.';
            $due_date_formatted = null;
        }

        if (!$error) {
            // 4. استدعاء دالة إنشاء المشروع بالمتغيرات الصحيحة
            $project_id = createProject(
                $course_id,
                $title,
                $description,
                $instructions,
                $due_date_formatted, // التاريخ بالتنسيق الصحيح
                $teacher_id          // معرّف المستخدم (المعلم)
            );
            
            // 5. التحقق من نتيجة العملية
            if ($project_id) {
                // تم النجاح، إعادة التوجيه إلى صفحة المقرر
                header('Location: course.php?id=' . $course_id);
                exit; // مهم جداً إيقاف تنفيذ الكود بعد إعادة التوجيه
            } else {
                // حدث فشل
                $error = 'حدث خطأ في إنشاء المشروع. يرجى المحاولة مرة أخرى.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(SITE_TITLE); ?> - <?php echo htmlspecialchars($page_title); ?></title>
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
        <div class="container" style="max-width: 700px;">
            <!-- رأس الصفحة -->
            <div class="page-header animate-slide-in-up">
                <a href="course.php?id=<?php echo $course_id; ?>" class="btn btn-sm btn-outline">→ العودة</a>
                <h1>إنشاء مشروع جديد</h1>
                <p><?php echo htmlspecialchars($course['name']); ?></p>
            </div>

            <!-- رسائل الخطأ والنجاح -->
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

            <!-- نموذج إنشاء المشروع -->
            <div class="section animate-slide-in-up">
                <div class="card">
                    <form method="POST" action="" class="card-body">
                        <div class="form-group">
                            <label for="title">عنوان المشروع</label>
                            <input type="text" id="title" name="title" required placeholder="عنوان المشروع">
                        </div>

                        <div class="form-group">
                            <label for="description">الوصف</label>
                            <textarea id="description" name="description" required placeholder="وصف المشروع" rows="4"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="instructions">التعليمات (اختياري)</label>
                            <textarea id="instructions" name="instructions" placeholder="تعليمات المشروع" rows="3"></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="due_date">الموعد النهائي</label>
                                <input type="datetime-local" id="due_date" name="due_date" required>
                            </div>

                            <div class="form-group">
                                <label for="status">الحالة</label>
                                <select id="status" name="status" required>
                                    <option value="published" selected>مفتوح</option>
                                    <option value="draft">مسودة</option>
                                    <option value="closed">مغلق</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="max_file_size">أقصى حجم ملف (ميجابايت)</label>
                                <input type="number" id="max_file_size" name="max_file_size" min="1" max="500" value="50">
                            </div>

                            <div class="form-group">
                                <label for="allowed_extensions">الصيغ المدعومة</label>
                                <input type="text" id="allowed_extensions" name="allowed_extensions" value="pdf,doc,docx,zip,rar">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                            إنشاء المشروع
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- التذييل -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> منصة المشاريع. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script src="<?php echo SITE_URL; ?>js/script.js"></script>
</body>
</html>
