<?php

require_once('url.php');
include('include/header.php');
require('../DB/dbconnect.php');

// جلب الفئة عند تعديلها عبر $_GET['edit_id'] أو عبر زر التعديل
if (isset($_GET['edit_id'])) {
    $sql = "SELECT * FROM categories WHERE categories_id = :i";
    $q = $con->prepare($sql);
    $q->execute(array("i" => $_GET['edit_id']));
    if ($q->rowCount()) {
        $row = $q->fetch();
    }
}

// إذا تم إرسال طلب مع action
if (isset($_POST['categories_id'], $_POST['action'])) {
    switch ($_POST['action']) {
        // ............ تعديل ............//
        case 'edit':
            $sql = "SELECT * FROM categories WHERE categories_id=:x";
            $q = $con->prepare($sql);
            $q->execute(array("x" => $_POST["categories_id"]));
            if ($q->rowCount()) {
                $row = $q->fetch();
            }
            break;

        case 'delete':
            // حذف السجل
            $sql = "DELETE FROM categories WHERE categories_id=:x";
            $q = $con->prepare($sql);
            $q->execute(array("x" => $_POST["categories_id"]));
            if ($q->rowCount()) {
                echo "<h2 class='success'>تم حذف السجل بنجاح</h2>";
            }
            break;

        // ............ تنشيط ............//
        case 'active':
            $sql = "UPDATE categories SET categories_active=1 WHERE categories_id=:x";
            $q = $con->prepare($sql);
            $q->execute(array("x" => $_POST["categories_id"]));
            if ($q->rowCount()) {
                echo "<h2 class='success'>تم تنشيط السجل بنجاح</h2>";
            }
            break;

        // ............ تعطيل ............//
        case 'inactive':
            $sql = "UPDATE categories SET categories_active=0 WHERE categories_id=:x";
            $q = $con->prepare($sql);
            $q->execute(array("x" => $_POST["categories_id"]));
            if ($q->rowCount()) {
                echo "<h2 class='success'>تم تعطيل السجل بنجاح</h2>";
            }
            break;
    }
}

// إضافة فئة جديدة أو تحديث الفئة
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST["categories_name"]) && isset($_POST["categories_img"])) {
    if (empty($_POST["categories_name"]) || empty($_POST["categories_img"])) {
        echo "<h2 class='error' style='color: red;'>يرجى ملء جميع الحقول قبل الإرسال.</h2>";
    } else {
        $categories_name = trim($_POST['categories_name']);
        $categories_img = trim($_POST['categories_img']);
        $categories_active = 1;

        // إذا كانت هناك فئة لتحديثها
        if (isset($_POST['categories_id']) && !empty($_POST['categories_id'])) {
            $categories_id = $_POST['categories_id'];
            $sql = "UPDATE categories SET categories_name = :n, categories_img = :img WHERE categories_id = :id";
            $q = $con->prepare($sql);
            $q->execute(array("n" => $categories_name, "img" => $categories_img, "id" => $categories_id));
            echo "<h2 class='success' style='color: green;'>تم تحديث الفئة بنجاح.</h2>";
        } else {
            // إضافة فئة جديدة
            $sql = "INSERT INTO categories (categories_name, categories_img, categories_active) VALUES (:n, :img, :act)";
            $q = $con->prepare($sql);
            $q->execute(array("n" => $categories_name, "img" => $categories_img, "act" => $categories_active));
            echo "<h2 class='success' style='color: green;'>تم إضافة الفئة بنجاح.</h2>";
        }
    }
}

?>

<!-- نموذج إضافة أو تعديل الفئة -->
<div class="row">
    <div class="col-md-8">
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-plus-circle"></i>
                <?php echo isset($_GET['edit_id']) ? "تحديث الفئة" : "إضافة فئة جديدة"; ?>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST" role="form">
                            <div class="form-group">
                                <label>الاسم</label>
                                <input name="categories_name" type="text"
                                    value="<?php if (isset($row))
                                        echo $row["categories_name"]; ?>" class="form-control"
                                    placeholder="أدخل اسم الفئة" />
                            </div>
                            <div class="form-group">
                                <label>الصورة</label>
                                <input type="file" name="categories_img" class="form-control" />
                            </div>
                            <?php if (isset($row)): ?>
                                <input type="hidden" name="categories_id" value="<?php echo $row['categories_id']; ?>" />
                            <?php endif; ?>
                            <div style="float:right;">
                                <button type="submit"
                                    class="btn btn-primary"><?php echo isset($row) ? "تحديث الفئة" : "إضافة الفئة"; ?></button>
                                <button type="reset" class="btn btn-danger">إلغاء</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr />

<!-- جدول الفئات -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-tasks"></i> الفئات
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>معرف الفئة</th>
                                <th>الصورة</th>
                                <th>الحالة</th>
                                <th>العملية</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM categories ORDER BY categories_id DESC";
                            $q = $con->prepare($sql);
                            $q->execute();
                            if ($q->rowCount()) {
                                foreach ($q->fetchAll() as $rows) {
                                    $categories_name = $rows["categories_name"];
                                    $categories_id = $rows["categories_id"];
                                    $categories_img = $rows["categories_img"];
                                    $categories_active = $rows["categories_active"];
                                    echo "
                                    <tr>
                                        <td>$categories_name</td>
                                        <td>$categories_id</td>
                                        <td><img src='$categories_img' alt='Image' width='100' /></td>
                                        <td>" . ($categories_active == 1 ? "نشط" : "غير نشط") . "</td>
                                        <td>
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='categories_id' value='$categories_id' />
                                                <button type='submit' name='action' value='edit' class='btn btn-success'>تعديل</button>
                                            </form>
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='categories_id' value='$categories_id' />
                                                <button type='submit' name='action' value='delete' class='btn btn-danger'>حذف</button>
                                            </form>" .
                                        ($categories_active == 1 ?
                                            "<form method='POST' style='display:inline;'>
                                                    <input type='hidden' name='categories_id' value='$categories_id' />
                                                    <button type='submit' name='action' value='inactive' class='btn btn-primary'>تعطيل</button>
                                                </form>" :
                                            "<form method='POST' style='display:inline;'>
                                                    <input type='hidden' name='categories_id' value='$categories_id' />
                                                    <button type='submit' name='action' value='active' class='btn btn-warning'>تنشيط</button>
                                                </form>") .
                                        "</td></tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('include/footer.php'); ?>
