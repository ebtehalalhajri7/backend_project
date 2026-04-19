<?php
require_once('url.php');
include('include/header.php');
require('../DB/dbconnect.php');

$user_id = '';
$name = '';
$email = '';
$gender = '';
$birthdate = '';
$privilege = 'user';

if (isset($_POST['action'])) {

    switch ($_POST['action']) {

        case 'edit':
            $sql = "SELECT * FROM users WHERE user_id = :id";
            $q = $con->prepare($sql);
            $q->execute(["id" => $_POST['user_id']]);
            if ($q->rowCount()) {
                $row = $q->fetch();
                $user_id = $row['user_id'];
                $name = $row['user_name'];
                $email = $row['user_email'];
                $gender = $row['user_gender'];
                $birthdate = $row['user_birthday'];
                $privilege = $row['user_privilege'] == 1 ? 'admin' : 'user';
            }
            break;

        case 'update':
            $user_id = $_POST['user_id'];
            $name = $_POST['name'];
            $email = $_POST['email'];
            $gender = $_POST['gender'];
            $birthdate = $_POST['birthdate'];
            $privilege = ($_POST['privilege'] == 'admin') ? 1 : 0;

            $sql_old = "SELECT user_password FROM users WHERE user_id = :id";
            $q_old = $con->prepare($sql_old);
            $q_old->execute(['id' => $user_id]);
            $old = $q_old->fetch();

            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            } else {
                $password = $old['user_password'];
            }

            $sql = "UPDATE users SET 
                        user_name = :name,
                        user_email = :email,
                        user_password = :password,
                        user_gender = :gender,
                        user_birthday = :birthdate,
                        user_privilege = :privilege
                    WHERE user_id = :id";

            $con->prepare($sql)->execute([
                "name" => $name,
                "email" => $email,
                "password" => $password,
                "gender" => $gender,
                "birthdate" => $birthdate,
                "privilege" => $privilege,
                "id" => $user_id
            ]);

            echo "<h2 class='success'>تم التحديث</h2>";
            break;

        case 'delete':
            $con->prepare("DELETE FROM users WHERE user_id=:id")
                ->execute(["id" => $_POST['user_id']]);
            echo "<h2 class='success'>تم الحذف</h2>";
            break;

        case 'active':
            $con->prepare("UPDATE users SET user_active=1 WHERE user_id=:id")
                ->execute(["id" => $_POST['user_id']]);
            break;

        case 'inactive':
            $con->prepare("UPDATE users SET user_active=0 WHERE user_id=:id")
                ->execute(["id" => $_POST['user_id']]);
            break;
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'add') {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $gender = $_POST['gender'];
    $birthdate = $_POST['birthdate'];
    $privilege = ($_POST['privilege'] == 'admin') ? 1 : 0;

    $check = $con->prepare("SELECT * FROM users WHERE user_email=:email");
    $check->execute(['email' => $email]);

    if ($check->rowCount() > 0) {
        echo "<h2 class='error'>الإيميل مستخدم</h2>";
    } else {

        $sql = "INSERT INTO users 
        (user_name,user_email,user_password,user_gender,user_birthday,user_privilege,user_active)
        VALUES (:n,:e,:p,:g,:b,:pr,1)";

        $con->prepare($sql)->execute([
            "n" => $name,
            "e" => $email,
            "p" => $password,
            "g" => $gender,
            "b" => $birthdate,
            "pr" => $privilege
        ]);

        echo "<h2 class='success'>تمت الإضافة</h2>";
    }
}
?>

<form method="POST">
    <input type="hidden" name="user_id" value="<?= $user_id ?>">

    <input name="name" type="text" class="form-control" value="<?= htmlspecialchars($name) ?>" required>

    <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>

    <input name="password" type="password" class="form-control">

    <select name="gender" class="form-control">
        <option value="m" <?= $gender == 'm' ? 'selected' : '' ?>>ذكر</option>
        <option value="f" <?= $gender == 'f' ? 'selected' : '' ?>>أنثى</option>
    </select>

    <input name="birthdate" type="date" class="form-control" value="<?= $birthdate ?>" required>

    <select name="privilege" class="form-control">
        <option value="user" <?= $privilege == 'user' ? 'selected' : '' ?>>مستخدم</option>
        <option value="admin" <?= $privilege == 'admin' ? 'selected' : '' ?>>مشرف</option>
    </select>

    <button type="submit" name="action"
        value="<?= $user_id ? 'update' : 'add' ?>"
        class="btn btn-primary">
        <?= $user_id ? 'تحديث' : 'إضافة' ?>
    </button>
</form>

<hr>

<table class="table table-bordered">
<tr>
    <th>#</th>
    <th>الاسم</th>
    <th>الإيميل</th>
    <th>الجنس</th>
    <th>تاريخ الميلاد</th>
    <th>الصلاحية</th>
    <th>الحالة</th>
    <th>الإجراءات</th>
</tr>

<?php
$q = $con->query("SELECT * FROM users");

foreach ($q as $r) {
    ?>
    <tr>
        <td><?= $r['user_id'] ?></td>
        <td><?= htmlspecialchars($r['user_name']) ?></td>
        <td><?= htmlspecialchars($r['user_email']) ?></td>
        <td><?= $r['user_gender'] == 'm' ? 'ذكر' : 'أنثى' ?></td>
        <td><?= $r['user_birthday'] ?></td>
        <td><?= $r['user_privilege'] ? 'مشرف' : 'مستخدم' ?></td>
        <td><?= $r['user_active'] ? 'نشط' : 'غير نشط' ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="user_id" value="<?= $r['user_id'] ?>">
                <button name="action" value="edit" class="btn btn-success">تعديل</button>
            </form>

            <form method="POST" style="display:inline;">
                <input type="hidden" name="user_id" value="<?= $r['user_id'] ?>">
                <button name="action" value="delete" class="btn btn-danger" onclick="return confirm('تأكيد؟')">حذف</button>
            </form>

            <form method="POST" style="display:inline;">
                <input type="hidden" name="user_id" value="<?= $r['user_id'] ?>">
                <button name="action" value="<?= $r['user_active'] ? 'inactive' : 'active' ?>" class="btn btn-warning">
                    <?= $r['user_active'] ? 'تعطيل' : 'تنشيط' ?>
                </button>
            </form>
        </td>
    </tr>
<?php } ?>
</table>

<?php include('include/footer.php'); ?>