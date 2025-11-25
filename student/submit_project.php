<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('student');

$student_id = $_SESSION['user_id'];
$project_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$project_id) {
    header('Location: projects.php');
    exit;
}

$project = getProjectByIdFull($project_id);
if (!$project) {
    header('Location: projects.php');
    exit;
}

// التحقق من أن الطالب مسجل في المقرر
$course_id = $project['course_id'];
$enrollment = $GLOBALS['conn']->query("
    SELECT id 
    FROM course_enrollments 
    WHERE course_id = $course_id AND student_id = $student_id
")->fetch_assoc();

if (!$enrollment) {
    header('Location: projects.php');
    exit;
}

$message = '';
$error = '';
$submission = getStudentSubmission($project_id, $student_id);

// معالجة رفع الملف
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['project_file'])) {
    $file = $_FILES['project_file'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        // التحقق من الامتداد
        if (!isValidFileExtension($file['name'])) {
            $error = 'نوع الملف غير مدعوم. الملفات المسموح بها: ' . implode(', ', ALLOWED_EXTENSIONS);
        }
        // التحقق من الحجم
        elseif ($file['size'] > MAX_FILE_SIZE) {
            $error = 'حجم الملف أكبر من الحد الأقصى المسموح به (' . formatFileSize(MAX_FILE_SIZE) . ')';
        }
        else {
            // إنشاء مجلد الرفع إذا لم يكن موجوداً
            if (!is_dir(UPLOAD_DIR)) {
                mkdir(UPLOAD_DIR, 0755, true);
            }

            // توليد اسم فريد
            $unique_filename = generateUniqueFileName($file['name']);
            $file_path = UPLOAD_DIR . $unique_filename;

            // نقل الملف
            if (move_uploaded_file($file['tmp_name'], $file_path)) {
                // حفظ في قاعدة البيانات (نخزن فقط اسم الملف بدون مجلد)
                $submission_id = submitProject(
                    $project_id,
                    $student_id,
                    basename($unique_filename),  // اسم الملف فقط
                    basename($unique_filename),  // لا نضيف uploads/ هنا
                    $file['size']
                );

                if ($submission_id) {
                    // إشعار للمدرس
                    createNotification(
                        $project['created_by'],
                        'تسليم جديد',
                        'تم تسليم مشروع جديد من قبل الطالب',
                        'info',
                        $project_id,
                        'project'
                    );

                    $message = 'تم رفع المشروع بنجاح ✅';
                    $submission = getStudentSubmission($project_id, $student_id);
                } else {
                    $error = 'حدث خطأ أثناء حفظ بيانات التسليم في قاعدة البيانات.';
                    unlink($file_path);
                }
            } else {
                $error = 'تعذر رفع الملف. تحقق من صلاحيات مجلد الرفع.';
            }
        }
    } else {
        $error = 'يرجى اختيار ملف صالح للرفع.';
    }
}

// التحقق من انتهاء المهلة
$is_late = strtotime(date('Y-m-d H:i:s')) > strtotime($project['due_date']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسليم المشروع - <?php echo sanitize($project['title']); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .submit-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
        }
        .project-info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .project-info h1 { margin: 0 0 10px 0; color: #333; }
        .project-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 15px;
        }
        .meta-item { padding: 10px; background: #f8f9fa; border-radius: 5px; }
        .meta-item strong { display: block; color: #667eea; margin-bottom: 5px; }
        .project-description { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; line-height: 1.6; }
        .upload-form { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .file-input-wrapper { position: relative; display: inline-block; cursor: pointer; margin-bottom: 20px; }
        .file-input-wrapper input[type="file"] { position: absolute; left: -9999px; }
        .file-input-label { display: block; padding: 20px; border: 2px dashed #667eea; border-radius: 8px; text-align: center; background: #f8f9ff; transition: all 0.3s; }
        .file-input-wrapper:hover .file-input-label { border-color: #764ba2; background: #f0f1ff; }
        .file-name { margin-top: 10px; padding: 10px; background: #e8f5e9; border-radius: 5px; color: #2e7d32; display: none; }
        .message { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .message.warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .btn { padding: 12px 24px; background: #667eea; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1em; transition: background 0.3s; }
        .btn:hover { background: #764ba2; }
        .btn:disabled { background: #ccc; cursor: not-allowed; }
        .submission-history { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .submission-item { padding: 15px; border: 1px solid #eee; border-radius: 5px; margin-bottom: 10px; }
        .feedback-box { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 20px; border-right: 4px solid #667eea; }
        .grade-display { font-size: 1.5em; font-weight: bold; color: #667eea; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="../index.php" class="nav-logo">📚 منصة المشاريع</a>
            <ul class="nav-menu">
                <li><a href="courses.php">مقرراتي</a></li>
                <li><a href="submissions.php">تسليماتي</a></li>
                <li><a href="../logout.php">تسجيل الخروج</a></li>
            </ul>
        </div>
    </nav>

    <div class="submit-container">
        <a href="project.php?id=<?php echo $project_id; ?>" class="back-btn">← العودة إلى المشروع</a>

        <div class="project-info">
            <h1><?php echo sanitize($project['title']); ?></h1>

            <div class="project-meta">
                <div class="meta-item"><strong>المقرر</strong><?php echo sanitize($project['course_name']); ?></div>
                <div class="meta-item"><strong>تاريخ الاستحقاق</strong><?php echo formatDate($project['due_date']); ?></div>
                <div class="meta-item"><strong>الوقت المتبقي</strong><?php echo getTimeRemaining($project['due_date']); ?></div>
                <div class="meta-item"><strong>الحالة</strong>
                    <?php echo $is_late ? '<span style="color:#ef4444;">انتهت المهلة</span>' : '<span style="color:#10b981;">في الوقت المحدد</span>'; ?>
                </div>
            </div>

            <div class="project-description">
                <h3>وصف المشروع</h3>
                <?php echo nl2br(sanitize($project['description'])); ?>

                <h3>التعليمات</h3>
                <?php echo nl2br(sanitize($project['instructions'])); ?>
            </div>

            <?php if ($message): ?><div class="message success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="message error"><?php echo $error; ?></div><?php endif; ?>

            <?php if ($submission): ?>
                <div class="submission-history">
                    <h3>التسليم الحالي</h3>
                    <div class="submission-item">
                        <p><strong>اسم الملف:</strong> <?php echo sanitize($submission['file_name']); ?></p>
                        <p><strong>تاريخ التسليم:</strong> <?php echo formatDate($submission['submission_date']); ?></p>
                        <p><strong>الحجم:</strong> <?php echo formatFileSize($submission['file_size']); ?></p>
                        <?php if ($submission['grade'] !== null): ?>
                            <div class="feedback-box">
                                <h4>الدرجة: <span class="grade-display"><?php echo $submission['grade']; ?> / 100</span></h4>
                                <?php if ($submission['feedback']): ?>
                                    <p><strong>ملاحظات المدرس:</strong> <?php echo nl2br(sanitize($submission['feedback'])); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="upload-form">
                    <h2>رفع المشروع</h2>
                    <?php if (!$is_late): ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="file-input-wrapper">
                                <input type="file" name="project_file" id="project_file" required>
                                <label for="project_file" class="file-input-label">
                                    <p>اسحب وأفلت الملف هنا أو انقر للاختيار</p>
                                </label>
                                <div class="file-name" id="file_name_display"></div>
                            </div>
                            <button type="submit" class="btn">تسليم المشروع</button>
                        </form>
                    <?php else: ?>
                        <div class="message warning">انتهت مهلة التسليم. لا يمكنك رفع المشروع.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.getElementById('project_file')?.addEventListener('change', function() {
            const fileName = this.files[0] ? this.files[0].name : '';
            const display = document.getElementById('file_name_display');
            if (fileName) {
                display.textContent = 'الملف المختار: ' + fileName;
                display.style.display = 'block';
            } else {
                display.style.display = 'none';
            }
        });
    </script>
</body>
</html>
