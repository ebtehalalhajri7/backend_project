<?php
session_start();
require('../DB/dbconnect.php'); // الاتصال بقاعدة البيانات

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التحقق من البريد الإلكتروني
    if (empty($_POST['email'])) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // التحقق من كلمة المرور
    if (empty($_POST['password'])) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($_POST['password']) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    }

    // إذا لم تكن هناك أخطاء، يتم التحقق من المستخدم في قاعدة البيانات
    if (empty($errors)) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $con->prepare("SELECT * FROM users WHERE user_email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['user_password'])) {
            // حفظ بيانات المستخدم في الجلسة
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['user_privilege'];
            $_SESSION['users'] = $user['user_name']; // حفظ الاسم في الجلسة

            // التوجيه حسب الصلاحية
            if ($user['user_privilege'] == 1) {
                header("Location: ../admin/Dashboard.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }
        } else {
            $errors['login'] = "Incorrect email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            text-align: left;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            width: 650px;
            height: 400px;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .container h2 {
            margin-bottom: 20px;
            color: #333;
            font-size: 26px;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: center;
        }

        .input-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            font-size: 16px;
            color: #555;
        }

        .input-group input {
            width: 65%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 6px rgba(0, 123, 255, 0.5);
        }

        .error {
            color: red;
            font-size: 14px;
            display: block;
            margin-top: 5px;
        }

        button {
            width: 40%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            font-size: 18px;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }

        a {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Login</h2>
        <form method="post" action="">
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                <span class="error"><?php echo $errors['password'] ?? ''; ?></span>
            </div>
            <button type="submit">Login</button>
            <span class="error"><?php echo $errors['login'] ?? ''; ?></span>
        </form>
        <h5> ? Don't have an account <a href="create.php"> Create one</a></h5>
    </div>
</body>

</html>