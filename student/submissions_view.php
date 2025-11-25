<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireRole('student');

$student_id = $_SESSION['user_id'];
$submissions = getStudentSubmissions($student_id);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسليماتي - منصة المشاريع</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .submissions-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
        }

        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 16px;
            background: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .filter-btn:hover {
            border-color: #667eea;
        }

        .submissions-grid {
            display: grid;
            gap: 20px;
        }

        .submission-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .submission-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .submission-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
        }

        .submission-header h3 {
            margin: 0 0 5px 0;
            font-size: 1.2em;
        }

        .submission-meta {
            font-size: 0.9em;
            opacity: 0.9;
        }

        .submission-body {
            padding: 20px;
        }

        .submission-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .info-item {
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            border-right: 3px solid #667eea;
        }

        .info-item strong {
            display: block;
            color: #667eea;
            margin-bottom: 5px;
            font-size: 0.9em;
        }

        .info-item span {
            display: block;
            color: #333;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 500;
        }

        .status-submitted {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-reviewed {
            background: #fff3e0;
            color: #f57c00;
        }

        .status-graded {
            background: #e8f5e9;
            color: #388e3c;
        }

        .status-returned {
            background: #fce4ec;
            color: #c2185b;
        }

        .feedback-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            border-right: 4px solid #667eea;
        }

        .feedback-section h4 {
            margin-top: 0;
            color: #667eea;
        }

        .grade-display {
            font-size: 1.8em;
            font-weight: bold;
            color: #667eea;
            margin: 10px 0;
        }

        .feedback-comments {
            background: white;
            padding: 10px;
            border-radius: 3px;
            margin-top: 10px;
            line-height: 1.6;
        }

        .submission-footer {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn {
            padding: 10px 16px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9em;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #764ba2;
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #333;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state p {
            font-size: 1.1em;
            margin-bottom: 20px;
        }

        .late-badge {
            display: inline-block;
            background: #ef4444;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.8em;
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="../index.php" class="nav-logo">📚 منصة المشاريع</a>
            <ul class="nav-menu">
                <li><a href="courses.php">مقرراتي</a></li>
                <li><a href="submissions_view.php" class="active">تسليماتي</a></li>
                <li><a href="../logout.php">تسجيل الخروج</a></li>
            </ul>
        </div>
    </nav>

    <div class="submissions-container">
        <div class="header">
            <h1>تسليماتي</h1>
            <p>جميع المشاريع التي قمت بتسليمها</p>
        </div>

        <div class="filters">
            <button class="filter-btn active" onclick="filterSubmissions('all')">الكل</button>
            <button class="filter-btn" onclick="filterSubmissions('submitted')">تم التسليم</button>
            <button class="filter-btn" onclick="filterSubmissions('reviewed')">تم المراجعة</button>
            <button class="filter-btn" onclick="filterSubmissions('graded')">تم التقييم</button>
        </div>

        <div class="submissions-grid">
            <?php if (count($submissions) > 0): ?>
                <?php foreach ($submissions as $submission): ?>
                    <div class="submission-card" data-status="<?php echo $submission['status']; ?>">
                        <div class="submission-header">
                            <h3><?php echo sanitize($submission['project_title']); ?></h3>
                            <div class="submission-meta">
                                <?php echo sanitize($submission['course_name']); ?>
                            </div>
                        </div>
                        <div class="submission-body">
                            <div class="submission-info">
                                <div class="info-item">
                                    <strong>حالة التسليم</strong>
                                    <span>
                                        <span class="status-badge status-<?php echo $submission['status']; ?>">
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
                                    </span>
                                </div>
                                <div class="info-item">
                                    <strong>تاريخ التسليم</strong>
                                    <span><?php echo formatDate($submission['submission_date']); ?></span>
                                </div>
                                <div class="info-item">
                                    <strong>الإصدار</strong>
                                    <span><?php echo $submission['version']; ?></span>
                                </div>
                                <div class="info-item">
                                    <strong>حجم الملف</strong>
                                    <span><?php echo formatFileSize($submission['file_size']); ?></span>
                                </div>
                            </div>

                            <?php if ($submission['is_late']): ?>
                                <div style="margin-bottom: 15px;">
                                    <span class="late-badge">⚠️ تسليم متأخر</span>
                                </div>
                            <?php endif; ?>

                            <?php if ($submission['grade'] !== null): ?>
                                <div class="feedback-section">
                                    <h4>التقييم والملاحظات</h4>
                                    <div class="grade-display">
                                        <?php echo $submission['grade']; ?> / <?php echo $submission['max_grade'] ?? 100; ?>
                                    </div>
                                    <?php if ($submission['comments']): ?>
                                        <div class="feedback-comments">
                                            <?php echo nl2br(sanitize($submission['comments'])); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div class="submission-footer">
                                <a href="project.php?id=<?php echo $submission['project_id']; ?>" class="btn btn-secondary">عرض المشروع</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>لم تقم بتسليم أي مشاريع حتى الآن</p>
                    <a href="courses.php" class="btn">اذهب إلى مقرراتي</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function filterSubmissions(status) {
            const cards = document.querySelectorAll('.submission-card');
            const buttons = document.querySelectorAll('.filter-btn');

            // تحديث الأزرار
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // تصفية البطاقات
            cards.forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
