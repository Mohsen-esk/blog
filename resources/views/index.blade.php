<?php
// فایل: /home/mohsen/blog/index.php

require_once 'config/database.php';
require_once 'includes/functions.php';

// اگر قبلا لاگین کرده، به داشبورد بره
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$message = '';
$form_type = 'login'; // پیش‌فرض روی لاگین

// اگر کاربر روی ثبت‌نام کلیک کرده
if (isset($_GET['register'])) {
    $form_type = 'register';
}

// پردازش فرم لاگین
if ($_POST && !isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $message = showMessage('لطفا همه فیلدها رو پر کنید', 'error');
    } else {
        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php');
            exit();
        } else {
            $message = showMessage('نام کاربری یا رمز عبور اشتباه است', 'error');
        }
    }
}

// پردازش فرم ثبت‌نام
if ($_POST && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $message = showMessage('لطفا همه فیلدها رو پر کنید', 'error');
    } elseif ($password !== $confirm_password) {
        $message = showMessage('رمز عبور و تکرار آن یکسان نیست', 'error');
    } elseif (strlen($password) < 6) {
        $message = showMessage('رمز عبور باید حداقل 6 کاراکتر باشد', 'error');
    } else {
        // چک کردن اینکه نام کاربری تکراری نباشه
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->fetch()) {
            $message = showMessage('این نام کاربری قبلا استفاده شده', 'error');
        } else {
            // ثبت کاربر جدید
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            
            if ($stmt->execute([$username, $hashed_password])) {
                $message = showMessage('ثبت‌نام با موفقیت انجام شد! حالا می‌توانید وارد شوید', 'success');
                $form_type = 'login';
            } else {
                $message = showMessage('خطا در ثبت‌نام. لطفا دوباره تلاش کنید', 'error');
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>وبلاگ من</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>خوش آمدید به وبلاگ من</h1>
        </div>
    </div>

    <div class="container">
        <?php echo $message; ?>
        
        <div class="form-container">
            <?php if ($form_type === 'login'): ?>
                <h2 style="text-align: center; margin-bottom: 30px;">ورود به سیستم</h2>
                
                <form method="POST">
                    <div class="form-group">
                        <label>نام کاربری:</label>
                        <input type="text" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label>رمز عبور:</label>
                        <input type="password" name="password" required>
                    </div>
                    
                    <button type="submit" class="btn">ورود</button>
                </form>
                
                <div class="text-center" style="margin-top: 20px;">
                    <p>حساب کاربری ندارید؟ <a href="?register=1">ثبت‌نام کنید</a></p>
                </div>
                
            <?php else: ?>
                <h2 style="text-align: center; margin-bottom: 30px;">ثبت‌نام</h2>
                
                <form method="POST">
                    <div class="form-group">
                        <label>نام کاربری:</label>
                        <input type="text" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label>رمز عبور:</label>
                        <input type="password" name="password" required>
                    </div>
                    
                    <div class="form-group">
                        <label>تکرار رمز عبور:</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" name="register" class="btn">ثبت‌نام</button>
                </form>
                
                <div class="text-center" style="margin-top: 20px;">
                    <p>قبلا ثبت‌نام کرده‌اید؟ <a href="index.php">وارد شوید</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>