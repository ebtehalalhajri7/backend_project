<?php
require_once('url.php');
include('include/header.php');
require('../DB/dbconnect.php');

// عمليات تعديل، حذف، تنشيط وتعطيل الفئة
if (isset($_POST['describe_categories_id'], $_POST['action'])) {
    switch ($_POST['action']) {
        // ............edit............//
        case 'edit':
            if (isset($_POST['describe_categories_name'], $_POST['describe_categories_img'], $_POST['describe_categories_date'], $_POST['describe_categories_file'], $_POST['categories_id'])) {
                // تحديث البيانات في قاعدة البيانات
                $sql_update = "UPDATE describe_categories SET 
                                describe_categories_name = :n, 
                                describe_categories_img = :img, 
                                describe_categories_file = :f, 
                                describe_categories_date = :d, 
                                categories_id = :id 
                               WHERE describe_categories_id = :x";

                $q_update = $con->prepare($sql_update);
                $q_update->execute(array(
                    "n" => $_POST['describe_categories_name'],
                    "img" => $_POST['describe_categories_img'],
                    "f" => $_POST['describe_categories_file'],
                    "d" => $_POST['describe_categories_date'],
                    "id" => $_POST['categories_id'],
                    "x" => $_POST['describe_categories_id']
                ));

                if ($q_update->rowCount()) {
                    echo "<h2 class='success' style='color: green;'>تم تحديث الفئة بنجاح.</h2>";
                } else {
                    echo "<h2 class='error' style='color: red;'>لم يتم إجراء أي تغييرات أو حدث خطأ.</h2>";
                }
            }
            break;

        case 'delete':
            $sql = "DELETE FROM describe_categories WHERE describe_categories_id=:x";
            $q = $con->prepare($sql);
            $q->execute(array("x" => $_POST["describe_categories_id"]));
            if ($q->rowCount()) {
                echo "<h2 class='success'>تم حذف السجل بنجاح.</h2>";
            }
            break;

        // ............active............//
        case 'active':
            $sql = "UPDATE describe_categories SET describe_categories_active=1 WHERE describe_categories_id=:x";
            $q = $con->prepare($sql);
            $q->execute(array("x" => $_POST["describe_categories_id"]));
            if ($q->rowCount()) {
                echo "<h2 class='success'>تم تنشيط السجل بنجاح.</h2>";
            }
            break;

        // ............inactive............//
        case 'inactive':
            $sql = "UPDATE describe_categories SET describe_categories_active=0 WHERE describe_categories_id=:x";
            $q = $con->prepare($sql);
            $q->execute(array("x" => $_POST["describe_categories_id"]));
            if ($q->rowCount()) {
                echo "<h2 class='success'>تم تعطيل السجل بنجاح.</h2>";
            }
            break;
    }
}

// إضافة فئة جديدة
if ($_SERVER['REQUEST_METHOD'] == "POST" && !isset($_POST['action'])) {
    if (empty($_POST["describe_categories_name"]) || empty($_POST["describe_categories_img"]) || empty($_POST["describe_categories_date"]) || empty($_POST["describe_categories_file"]) || empty($_POST["categories_id"])) {
        echo "<h2 class='error' style='color: red;'>يرجى ملء جميع الحقول قبل الإرسال.</h2>";
    } else {
        $describe_categories_name = trim($_POST['describe_categories_name']);
        $describe_categories_date = trim($_POST['describe_categories_date']);
        $describe_categories_file = trim($_POST['describe_categories_file']);
        $describe_categories_img = trim($_POST['describe_categories_img']);
        $categories_id = trim($_POST['categories_id']); // تعيين قيمة $categories_id من الحقل في النموذج
        $active = 1;

        // تحقق من وجود categories_id في جدول categories
        $sql_check_category = "SELECT COUNT(*) FROM categories WHERE categories_id = :id";
        $q_check = $con->prepare($sql_check_category);
        $q_check->execute(array("id" => $categories_id));
        $category_exists = $q_check->fetchColumn();

        if ($category_exists == 0) {
            echo "<h2 class='error' style='color: red;'>معرف الفئة المحدد غير موجود.</h2>";
        } else {
            // إدخال البيانات في جدول describe_categories إذا كان categories_id موجوداً
            $sql = "INSERT INTO describe_categories(describe_categories_name, describe_categories_img, describe_categories_file, describe_categories_date, categories_id, describe_categories_active) 
                    VALUES (:n, :img, :f, :d, :id, :act)";
            $q = $con->prepare($sql);
            $q->execute(array("n" => $describe_categories_name, "img" => $describe_categories_img, "f" => $describe_categories_file, "d" => $describe_categories_date, "id" => $categories_id, "act" => $active));

            if ($q->rowCount() > 0) {
                echo "<h2 class='success' style='color: green;'>تم إضافة الفئة بنجاح.</h2>";
            } else {
                echo "<h2 class='error' style='color: red;'>حدث خطأ أثناء إضافة الفئة. يرجى المحاولة مرة أخرى.</h2>";
            }
        }
    }
}

// تحديث بيانات الفئة الوصفية عند الضغط على تعديل
if (isset($_POST['describe_categories_id'], $_POST['describe_categories_name'], $_POST['describe_categories_description'])) {
    $describe_categories_id = $_POST['describe_categories_id'];
    $describe_categories_name = $_POST['describe_categories_name'];
    $describe_categories_description = $_POST['describe_categories_description'];

    if (empty($describe_categories_name) || empty($describe_categories_description)) {
        echo "<h2 class='error' style='color: red;'>يرجى ملء جميع الحقول قبل الإرسال.</h2>";
    } else {
        // تحديث البيانات في قاعدة البيانات
        $sql = "UPDATE describe_categories SET describe_categories_name = :name, describe_categories_description = :description WHERE describe_categories_id = :id";
        $q = $con->prepare($sql);
        $q->execute(array("name" => $describe_categories_name, "description" => $describe_categories_description, "id" => $describe_categories_id));

        if ($q->rowCount()) {
            echo "<h2 class='success' style='color: green;'>تم تعديل الفئة بنجاح.</h2>";
        } else {
            echo "<h2 class='error' style='color: red;'>حدث خطأ أثناء تعديل الفئة. يرجى المحاولة مرة أخرى.</h2>";
        }
    }
}
?>

<!-- نموذج إضافة فئة جديدة -->
<div class="row">
    <div class="col-md-8">
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-plus-circle"></i> إضافة فئة وصفية جديدة
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <form role="form" method="POST">
                            <div class="form-group">
                                <label>التاريخ</label>
                                <input type="date" name="describe_categories_date" class="form-control" />
                            </div>

                            <div class="form-group">
                                <label>اختر صورة</label>
                                <input id="img" name="describe_categories_img" type="file" />
                            </div>

                            <div class="form-group">
                                <label>اختر ملف</label>
                                <input id="file" name="describe_categories_file" type="file" />
                            </div>

                            <div class="form-group">
                                <label>الاسم</label>
                                <input id="text" name="describe_categories_name" type="text" class="form-control" />
                            </div>

                            <div class="form-group">
                                <label>الفئة</label>
                                <select name="categories_id" class="form-control">
                                    <?php
                                    // الحصول على جميع الفئات من جدول categories
                                    $sql_categories = "SELECT categories_id, categories_name FROM categories";
                                    $q_categories = $con->prepare($sql_categories);
                                    $q_categories->execute();
                                    while ($row = $q_categories->fetch()) {
                                        echo "<option value='" . $row['categories_id'] . "'>" . $row['categories_name'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div style="float:right;">
                                <button type="submit" class="btn btn-primary">إضافة الفئة الوصفية</button>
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

<!-- جدول الفئات الوصفية -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-tasks"></i> الفئات الوصفية
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <thead>
                            <tr>
                                <th>الصورة</th>
                                <th>الملف</th>
                                <th>التاريخ</th>
                                <th>الاسم</th>
                                <th>الفئة</th>
                                <th>الحالة</th>
                                <th>العملية</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM describe_categories ORDER BY describe_categories_id DESC";
                            $q = $con->prepare($sql);
                            $q->execute();
                            $i = 1;
                            if ($q->rowCount()) {
                                foreach ($q->fetchAll() as $rows) {
                                    $describe_categories_name = $rows["describe_categories_name"];
                                    $describe_categories_file = $rows["describe_categories_file"];
                                    $describe_categories_date = $rows["describe_categories_date"];
                                    $describe_categories_id = $rows["describe_categories_id"];
                                    $describe_categories_img = $rows["describe_categories_img"];
                                    $categories_id = $rows["categories_id"];
                                    $describe_categories_active = $rows["describe_categories_active"];
                                    echo "
                                    <tr>
                                        <td><img src='$describe_categories_img' alt='Image' width='100' /></td>
                                        <td><a href='$describe_categories_file'>الملف</a></td>
                                        <td>$describe_categories_date</td>
                                        <td>$describe_categories_name</td>
                                        <td>$categories_id</td>
                                        <td>" . ($describe_categories_active == 1 ? 'نشط' : 'غير نشط') . "</td>
                                        <td>
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='describe_categories_id' value='$describe_categories_id' />
                                                <button type='submit' name='action' value='edit' class='btn btn-success'>تعديل</button>
                                            </form>
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='describe_categories_id' value='$describe_categories_id' />
                                                <button type='submit' name='action' value='delete' class='btn btn-danger'>حذف</button>
                                            </form>";

                                    if ($describe_categories_active == 1) {
                                        echo "
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='describe_categories_id' value='$describe_categories_id' />
                                                <button type='submit' name='action' value='inactive' class='btn btn-primary'>تعطيل</button>
                                            </form>";
                                    } else {
                                        echo "
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='describe_categories_id' value='$describe_categories_id' />
                                                <button type='submit' name='action' value='active' class='btn btn-warning'>تنشيط</button>
                                            </form>";
                                    }

                                    echo "</td></tr>";
                                    $i++;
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

<?php
include('include/footer.php');
?>
