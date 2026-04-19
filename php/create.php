<?php
require('../DB/dbconnect.php');
// require('url.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $user_gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $message = "";
    $profile_image = "../uploads/default-profile.png"; // Default image
    $privilege = "user";  // Default role is "user"
    $active = 1;  // Default status is active

    // Data validation
    if (empty($name) || empty($email) || empty($password) || empty($user_gender) || empty($birthdate)) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif (strlen($password) < 6) { // Check password length
        $message = "Password must be at least 6 characters.";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if the email is already used
        $stmt = $con->prepare("SELECT * FROM users WHERE user_email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $message = "Email is already taken.";
        } else {
            // **Handle profile image upload**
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

            // Insert user data into the database
            $stmt = $con->prepare("INSERT INTO users (user_name, user_email, user_password,user_gender, user_birthday, user_profile, user_active, user_privilege) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashed_password, $user_gender, $birthdate, $profile_image, $active, $privilege])) {
                $message = "Registration successful. You can now <a href='login.php'>Login</a>.";
            } else {
                $message = "Error during registration.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet" />
    <link href="../css/style.css" rel="stylesheet" />
    <link href="../css/responsive.css" rel="stylesheet" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../css/login.css">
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
            background-image: url('../uploads/default-profile.png');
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
    </style>
</head>

<body>
    <div class="container">
        <h2>Create Account</h2>
        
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
                <input type="text" id="name" name="name" required class="form-control">
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required class="form-control">
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required class="form-control">
            </div>
            <div class="form-group">
                <label for="birthdate">Birthdate:</label>
                <input type="date" id="birthdate" name="birthdate" required class="form-control">
            </div>
            <div class="form-group">
                <label for="gender">Gender:</label>
                <select id="gender" name="gender" required class="form-control">
                    <option value="">Select Gender</option>
                    <option value="m">Male</option>
                    <option value="f">Female</option>
                </select>
            </div>
            
            <div class="form-group">
                <button type="submit" name="register" class="btn btn-primary">Register</button>
            </div>
        </form>
        <h5>Do you have an account? <a href="login.php" style="color: #007bff;">Login</a></h5>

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
 