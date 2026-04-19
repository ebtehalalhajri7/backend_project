<?php
require('../DB/dbconnect.php');
session_start();

// تحقق من أن المستخدم قد سجل دخوله
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // إعادة التوجيه إلى صفحة الدخول إذا لم يكن المستخدم مسجلاً
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// جلب بيانات المستخدم من قاعدة البيانات
$stmt = $con->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $profile_image = $user['user_profile']; // الحفاظ على الصورة القديمة إذا لم يتم تحميل صورة جديدة
    
    // التعامل مع تحميل صورة جديدة
    if (!empty($_FILES["profile"]["name"])) {
        $target_dir = "../uploads/";
        $imageFileType = strtolower(pathinfo($_FILES["profile"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . "." . $imageFileType;
        $target_file = $target_dir . $new_filename;

        // Validate the file type
        $allowed_types = ["jpg", "jpeg", "png", "gif"];
        if (!in_array($imageFileType, $allowed_types)) {
            $message = "Only JPG, JPEG, PNG & GIF files are allowed.";
        } elseif ($_FILES["profile"]["size"] > 5000000) { // Max size 5MB
            $message = "File size should not exceed 5MB.";
        } else {
            if (move_uploaded_file($_FILES["profile"]["tmp_name"], $target_file)) {
                $profile_image = $target_file;
            } else {
                $message = "Error uploading profile image.";
            }
        }
    }

    // تحديث الاسم والصورة في قاعدة البيانات
    if (empty($name)) {
        $message = "Name is required.";
    } else {
        // تحديث البيانات في قاعدة البيانات
        $stmt = $con->prepare("UPDATE users SET user_name = ?, user_profile = ? WHERE user_id = ?");
        if ($stmt->execute([$name, $profile_image, $user_id])) {
            $message = "Profile updated successfully!";
        } else {
            $message = "Error updating profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
    <style>
        .profile-preview {
            width: 150px;
            height: 150px;
            background-size: cover;
            background-position: center;
            border-radius: 50%;
            border: 2px solid #ddd;
            position: relative;
            margin: 0 auto;
            background-image: url('<?php echo $user['user_profile']; ?>');
        }
        .profile-preview input[type="file"] {
            display: none;
        }
        .profile-preview .upload-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
            cursor: pointer;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .btn-primary {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .alert {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Profile</h2>
        
        <?php if (!empty($message)) { ?>
                <div class="alert alert-info"><?php echo $message; ?></div>
        <?php } ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="profile"></label>
                <div class="profile-preview" id="profilePreview">
                    <input type="file" id="profile" name="profile" accept="image/*" onchange="previewImage(event)">
                    <label for="profile" class="upload-btn">
                        <i class="fas fa-plus"></i>
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo $user['user_name']; ?>" required class="form-control">
            </div>

            <div class="form-group">
                <button type="submit" name="update" class="btn btn-primary">Update Profile</button>
            </div>
        </form>

        <h5><a href="logout.php" style="color: #007bff;">Logout</a></h5>
    </div>

    <script>
        function previewImage(event) {
            const preview = document.getElementById('profilePreview');
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function () {
                    preview.style.backgroundImage = `url(${reader.result})`;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
