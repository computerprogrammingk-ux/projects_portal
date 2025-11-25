<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . SITE_URL . 'dashboard.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($username) || empty($password)) {
        $error = 'يرجى إدخال اسم المستخدم وكلمة المرور';
    } else {
        if (loginUser($username, $password)) {
            $redirect = isset($_SESSION['redirect_to']) ? $_SESSION['redirect_to'] : SITE_URL . 'dashboard.php';
            unset($_SESSION['redirect_to']);
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - <?php echo SITE_TITLE; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-container">
            <div class="auth-box animate-slide-in-up">
               
                <div class="auth-header">
    <!-- بداية: إضافة الشعار -->
    <img src="<?php echo SITE_URL; ?>images/tabuk.png" alt="شعار بوابة المشاريع" class="auth-logo">
    <!-- نهاية: إضافة الشعار -->
    
    <h1>بوابة رفع مشاريع الطلاب</h1>
    <p>تسجيل الدخول إلى حسابك</p>
</div>


                <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">✕</span>
                    <span><?php echo $error; ?></span>
                </div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label for="username">اسم المستخدم</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            required
                            placeholder="أدخل اسم المستخدم"
                            value="<?php echo htmlspecialchars($username); ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">كلمة المرور</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="أدخل كلمة المرور"
                        >
                    </div>

                    <div class="form-remember">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember" style="margin: 0;">تذكرني</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-bottom: 1rem;">
                        تسجيل الدخول
                    </button>
                </form>

                <div class="auth-footer">
                    <p>ليس لديك حساب؟ <a href="<?php echo SITE_URL; ?>register.php">إنشاء حساب جديد</a></p>
                </div>

                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-light); font-size: 0.875rem; color: var(--gray);">
                    <!-- <p><strong>بيانات تجريبية:</strong></p>
                    <p>طالب: student1 / password</p>
                    <p>مدرس: teacher1 / password</p> -->
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo SITE_URL; ?>js/script.js"></script>
</body>
</html>
