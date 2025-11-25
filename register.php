<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . SITE_URL . 'dashboard.php');
    exit;
}

$error = '';
$success = '';
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $role = isset($_POST['role']) ? trim($_POST['role']) : 'student';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $department = isset($_POST['department']) ? trim($_POST['department']) : '';

    $form_data = compact('username', 'email', 'full_name', 'role', 'phone', 'department');

    // التحقق من الحقول المطلوبة
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = 'يرجى ملء جميع الحقول المطلوبة';
    } elseif (!isValidEmail($email)) {
        $error = 'البريد الإلكتروني غير صحيح';
    } elseif (strlen($password) < PASSWORD_MIN_LENGTH) {
        $error = 'كلمة المرور يجب أن تكون ' . PASSWORD_MIN_LENGTH . ' أحرف على الأقل';
    } elseif ($password !== $password_confirm) {
        $error = 'كلمات المرور غير متطابقة';
    } elseif (strlen($username) < 3) {
        $error = 'اسم المستخدم يجب أن يكون 3 أحرف على الأقل';
    } else {
        $user_id = registerUser($username, $email, $password, $full_name, $role, $phone, $department);
        
        if ($user_id) {
            $success = 'تم إنشاء الحساب بنجاح! يرجى تسجيل الدخول.';
            $form_data = [];
            // إعادة التوجيه بعد 2 ثانية
            header('Refresh: 2; url=' . SITE_URL . 'login.php');
        } else {
            $error = 'اسم المستخدم أو البريد الإلكتروني موجود بالفعل';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-box animate-slide-in-up" style="max-width: 500px;">
                <div class="auth-header">
                    <h1>📚 منصة المشاريع</h1>
                    <p>إنشاء حساب جديد</p>
                </div>

                <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">✕</span>
                    <span><?php echo $error; ?></span>
                </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">✓</span>
                    <span><?php echo $success; ?></span>
                </div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">اسم المستخدم</label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                required
                                placeholder="اسم المستخدم"
                                value="<?php echo htmlspecialchars($form_data['username'] ?? ''); ?>"
                            >
                        </div>

                        <div class="form-group">
                            <label for="full_name">الاسم الكامل</label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                required
                                placeholder="الاسم الكامل"
                                value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            placeholder="البريد الإلكتروني"
                            value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                        >
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">كلمة المرور</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                placeholder="كلمة المرور"
                            >
                        </div>

                        <div class="form-group">
                            <label for="password_confirm">تأكيد كلمة المرور</label>
                            <input
                                type="password"
                                id="password_confirm"
                                name="password_confirm"
                                required
                                placeholder="تأكيد كلمة المرور"
                            >
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="role">الدور</label>
                            <select id="role" name="role" required>
                                <option value="student" <?php echo ($form_data['role'] ?? 'student') === 'student' ? 'selected' : ''; ?>>طالب</option>
                                <option value="teacher" <?php echo ($form_data['role'] ?? '') === 'teacher' ? 'selected' : ''; ?>>مدرس</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="department">القسم</label>
                            <input
                                type="text"
                                id="department"
                                name="department"
                                placeholder="القسم (اختياري)"
                                value="<?php echo htmlspecialchars($form_data['department'] ?? ''); ?>"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">رقم الهاتف</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="رقم الهاتف (اختياري)"
                            value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>"
                        >
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-bottom: 1rem;">
                        إنشاء الحساب
                    </button>
                </form>

                <div class="auth-footer">
                    <p>هل لديك حساب بالفعل؟ <a href="<?php echo SITE_URL; ?>login.php">تسجيل الدخول</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo SITE_URL; ?>js/script.js"></script>
</body>
</html>
