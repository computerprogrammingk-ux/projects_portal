<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('teacher');

// التأكد من وجود معرّف المقرر
if (!isset($_GET['id'])) {
    header('Location: courses.php');
    exit;
}

$course_id = intval($_GET['id']);
$course = getCourseById($course_id);
$teacher_id = $_SESSION['user_id'];

// التأكد من أن المدرس هو مالك المقرر
if (!$course || $course['teacher_id'] != $teacher_id) {
    header('Location: courses.php');
    exit;
}

$message = '';
$error = '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'students';

// التعامل مع طلب إضافة طالب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $student_email = trim($_POST['student_email']);
    $student = getUserByEmail($student_email);

    if ($student && $student['role'] === 'student') {
        if (enrollStudent($course_id, $student['id'])) {
            $message = 'تمت إضافة الطالب بنجاح!';
        } else {
            $error = 'خطأ: الطالب مسجل بالفعل في هذا المقرر.';
        }
    } else {
        $error = 'خطأ: لم يتم العثور على طالب بهذا البريد الإلكتروني.';
    }
}

// التعامل مع طلب إزالة طالب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_student'])) {
    $student_id = intval($_POST['student_id']);
    if (removeStudentFromCourse($course_id, $student_id)) {
        $message = 'تم إزالة الطالب بنجاح!';
    } else {
        $error = 'حدث خطأ أثناء إزالة الطالب.';
    }
}

// جلب الطلاب المسجلين
$students = getCourseStudents($course_id);

// جلب المشاريع
$projects = getCourseProjects($course_id);

// جلب الإحصائيات
$stats = getCourseStats($course_id);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المقرر - <?php echo sanitize($course['name']); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .manage-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .course-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .course-header h1 {
            margin: 0;
            font-size: 2em;
        }

        .course-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0e0e0;
        }

        .tabs a {
            padding: 15px 20px;
            text-decoration: none;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }

        .tabs a.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tabs a:hover {
            color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card h3 {
            margin: 0;
            color: #666;
            font-size: 0.9em;
        }

        .stat-card .number {
            font-size: 2em;
            color: #667eea;
            font-weight: bold;
            margin: 10px 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
            font-family: inherit;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #764ba2;
        }

        .btn-danger {
            background: #ef4444;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-small {
            padding: 5px 10px;
            font-size: 0.9em;
        }

        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: right;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }

        .table td {
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
        }

        .table tr:hover {
            background: #f8f9fa;
        }

        .add-form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #f0f0f0;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .back-btn:hover {
            background: #e0e0e0;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-state p {
            font-size: 1.1em;
        }
    </style>
</head>
<body>
    <!-- بداية القائمة العلوية (Navbar) -->
    <header class="header">
        <div class="container">
            <a href="../index.php" class="logo">
                <span class="logo-icon">📚</span>
                <span class="logo-text">منصة المشاريع</span>
            </a>
            
            <nav class="nav">
                <!-- هذا الجزء سيحتوي على روابط المستخدم -->
                <div class="nav-user">
                    <a href="courses.php" class="nav-link">مقرراتي</a>
                    <a href="../logout.php" class="btn btn-outline btn-sm">تسجيل الخروج</a>
                </div>
            </nav>

            <!-- زر القائمة للجوال (اختياري لكن موصى به) -->
        </div>
    </header>
    <!-- نهاية القائمة العلوية -->

    <div class="main-content"> <!-- إضافة حاوية للمحتوى الرئيسي -->
        <div class="container"> <!-- إضافة حاوية للمحتوى الرئيسي -->
            
            <!-- ... باقي محتوى صفحتك يبدأ من هنا ... -->
            <div class="manage-container">
                <a href="courses.php" class="back-btn">← العودة إلى المقررات</a>
                
                <!-- ... إلخ ... -->

        <div class="course-header">
            <h1><?php echo sanitize($course['name']); ?></h1>
            <p>رمز المقرر: <?php echo sanitize($course['code']); ?> | الفصل: <?php echo sanitize($course['semester']); ?></p>
        </div>

        <?php if ($message): ?>
            <div class="message success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>عدد الطلاب</h3>
                <div class="number"><?php echo $stats['students']; ?></div>
            </div>
            <div class="stat-card">
                <h3>عدد المشاريع</h3>
                <div class="number"><?php echo $stats['projects']; ?></div>
            </div>
            <div class="stat-card">
                <h3>عدد التسليمات</h3>
                <div class="number"><?php echo $stats['submissions']; ?></div>
            </div>
        </div>

        <div class="tabs">
            <a href="?id=<?php echo $course_id; ?>&tab=students" class="tab-link <?php echo $tab === 'students' ? 'active' : ''; ?>">إدارة الطلاب</a>
            <a href="?id=<?php echo $course_id; ?>&tab=projects" class="tab-link <?php echo $tab === 'projects' ? 'active' : ''; ?>">المشاريع</a>
        </div>

        <!-- تاب الطلاب -->
        <div id="students" class="tab-content <?php echo $tab === 'students' ? 'active' : ''; ?>">
            <div class="add-form">
                <h2>إضافة طالب جديد</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="student_email">بريد الطالب الإلكتروني</label>
                        <input type="email" id="student_email" name="student_email" required placeholder="student@example.com">
                    </div>
                    <button type="submit" name="add_student" class="btn">إضافة الطالب</button>
                </form>
            </div>

            <h2>الطلاب المسجلون (<?php echo count($students); ?>)</h2>
            <?php if (count($students) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>اسم الطالب</th>
                            <th>البريد الإلكتروني</th>
                            <th>القسم</th>
                            <th>تاريخ التسجيل</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo sanitize($student['full_name']); ?></td>
                            <td><?php echo sanitize($student['email']); ?></td>
                            <td><?php echo sanitize($student['department'] ?? '-'); ?></td>
                            <td><?php echo formatDate($student['created_at']); ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                    <button type="submit" name="remove_student" class="btn btn-danger btn-small" onclick="return confirm('هل أنت متأكد من إزالة هذا الطالب؟');">إزالة</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>لا يوجد طلاب مسجلون في هذا المقرر حتى الآن</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- تاب المشاريع -->
        <div id="projects" class="tab-content <?php echo $tab === 'projects' ? 'active' : ''; ?>">
            <a href="create-project.php?course_id=<?php echo $course_id; ?>" class="btn">+ مشروع جديد</a>
            
            <h2 style="margin-top: 30px;">المشاريع (<?php echo count($projects); ?>)</h2>
            <?php if (count($projects) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>اسم المشروع</th>
                            <th>تاريخ الاستحقاق</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?php echo sanitize($project['title']); ?></td>
                            <td><?php echo formatDate($project['due_date']); ?></td>
                            <td>
                                <span style="padding: 5px 10px; border-radius: 3px; background: #f0f0f0;">
                                    <?php 
                                    $status_text = [
                                        'draft' => 'مسودة',
                                        'published' => 'منشور',
                                        'closed' => 'مغلق',
                                        'grading' => 'قيد التقييم',
                                        'completed' => 'مكتمل'
                                    ];
                                    echo $status_text[$project['status']] ?? $project['status'];
                                    ?>
                                </span>
                            </td>
                            <td>
                                <a href="project.php?id=<?php echo $project['id']; ?>" class="btn btn-small">عرض</a>
                                <a href="edit-project.php?id=<?php echo $project['id']; ?>" class="btn btn-small">تعديل</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <p>لا توجد مشاريع في هذا المقرر حتى الآن</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
</body>
</html>
