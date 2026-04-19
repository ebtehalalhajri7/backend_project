<?php
require_once('url.php');
include('include/header.php');
require('../DB/dbconnect.php');

// تعريف المتغيرات
$describe_page_name = '';
$describe_page_description = '';
$describe_page_id = null;

// إضافة البيانات الجديدة إلى قاعدة البيانات
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // إضافة صفحة جديدة
    if (isset($_POST['describe_page_name'], $_POST['describe_page_description']) && !isset($_POST['describe_page_id'])) {
        $describe_page_name = trim($_POST['describe_page_name']);
        $describe_page_description = trim($_POST['describe_page_description']);

        if (empty($describe_page_name) || empty($describe_page_description)) {
            echo "<h2 class='error' style='color: red;'>يرجى ملء جميع الحقول قبل الإرسال.</h2>";
        } else {
            // إدخال البيانات في جدول describe_page
            $sql = "INSERT INTO describe_page (describe_page_name, describe_page_description, describe_page_active) VALUES (:name, :description, 1)";
            $q = $con->prepare($sql);
            $q->execute(array("name" => $describe_page_name, "description" => $describe_page_description));

            if ($q->rowCount() > 0) {
                echo "<h2 class='success' style='color: green;'>تم إضافة الصفحة بنجاح.</h2>";
            } else {
                echo "<h2 class='error' style='color: red;'>حدث خطأ أثناء إضافة الصفحة. يرجى المحاولة مرة أخرى.</h2>";
            }
        }
    }

    // تحديث حالة النشاط (تنشيط / تعطيل)
    if (isset($_POST['describe_page_id'], $_POST['action'])) {
        $describe_page_id = $_POST['describe_page_id'];
        $action = $_POST['action'];

        if ($action == 'activate') {
            $sql = "UPDATE describe_page SET describe_page_active = 1 WHERE describe_page_id = :id";
        } else if ($action == 'deactivate') {
            $sql = "UPDATE describe_page SET describe_page_active = 0 WHERE describe_page_id = :id";
        } else if ($action == 'delete') {
            $sql = "DELETE FROM describe_page WHERE describe_page_id = :id";
        }

        if (isset($sql)) {
            $q = $con->prepare($sql);
            $q->execute(array("id" => $describe_page_id));

            if ($q->rowCount()) {
                echo "<h2 class='success' style='color: green;'>تم تحديث البيانات بنجاح.</h2>";
            }
        }
    }

    // تعديل البيانات
    if (isset($_POST['describe_page_id'], $_POST['describe_page_name'], $_POST['describe_page_description'])) {
        $describe_page_id = $_POST['describe_page_id'];
        $describe_page_name = $_POST['describe_page_name'];
        $describe_page_description = $_POST['describe_page_description'];

        if (empty($describe_page_name) || empty($describe_page_description)) {
            echo "<h2 class='error' style='color: red;'>يرجى ملء جميع الحقول قبل الإرسال.</h2>";
        } else {
            // تحديث البيانات في قاعدة البيانات
            $sql = "UPDATE describe_page SET describe_page_name = :name, describe_page_description = :description WHERE describe_page_id = :id";
            $q = $con->prepare($sql);
            $q->execute(array("name" => $describe_page_name, "description" => $describe_page_description, "id" => $describe_page_id));

            if ($q->rowCount()) {
                echo "<h2 class='success' style='color: green;'>تم تعديل الصفحة بنجاح.</h2>";
            } else {
                echo "<h2 class='error' style='color: red;'>حدث خطأ أثناء تعديل الصفحة. يرجى المحاولة مرة أخرى.</h2>";
            }
        }
    }
}

// جلب البيانات عند النقر على تعديل
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    $describe_page_id = $_POST['describe_page_id'];
    $sql = "SELECT * FROM describe_page WHERE describe_page_id = :id";
    $q = $con->prepare($sql);
    $q->execute(array("id" => $describe_page_id));

    if ($q->rowCount()) {
        $row = $q->fetch();
        $describe_page_name = $row['describe_page_name'];
        $describe_page_description = $row['describe_page_description'];
    }
}
?>

<!-- Form Elements -->
<div class="row">
    <div class="col-md-8">
        <!-- Form Panel -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-plus-circle"></i> إضافة صفحة جديدة
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-12">
                        <form role="form" method="POST">
                            <!-- إدخال البيانات -->
                            <div class="form-group">
                                <label>الاسم</label>
                                <input type="text" name="describe_page_name" placeholder="الرجاء إدخال الاسم" class="form-control" value="<?php echo htmlspecialchars($describe_page_name); ?>" />
                            </div>
                            <div class="form-group">
                                <label>الوصف</label>
                                <textarea name="describe_page_description" placeholder="الرجاء إدخال الوصف" class="form-control" cols="30" rows="3"><?php echo htmlspecialchars($describe_page_description); ?></textarea>
                            </div>
                            <input type="hidden" name="describe_page_id" value="<?php echo $describe_page_id; ?>" />
                            <div style="float:right;">
                                <button type="submit" class="btn btn-primary">تعديل الصفحة</button>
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

<!-- جدول عرض البيانات -->
<div class="row">
    <div class="col-md-12">
        <!-- Advanced Tables -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-tasks"></i> صفحات الوصف
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>الوصف</th>
                                <th>الحالة</th>
                                <th>رقم القسم</th>
                                <th>العملية</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // جلب البيانات من جدول describe_page
                            $sql = "SELECT * FROM describe_page ORDER BY describe_page_id DESC";
                            $q = $con->prepare($sql);
                            $q->execute();

                            if ($q->rowCount()) {
                                foreach ($q->fetchAll() as $rows) {
                                    $describe_page_name = $rows["describe_page_name"];
                                    $describe_page_description = $rows["describe_page_description"];
                                    $describe_page_id = $rows["describe_page_id"];
                                    $describe_page_active = $rows["describe_page_active"];

                                    echo "
                                    <tr>
                                        <td>$describe_page_name</td>
                                        <td>$describe_page_description</td>
                                         <td>$describe_page_id</td>
                                        <td>" . ($describe_page_active == 1 ? 'نشط' : 'غير نشط') . "</td>
                                        <td>
                                            <!-- زر تعديل -->
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='describe_page_id' value='$describe_page_id' />
                                                <button type='submit' name='action' value='edit' class='btn btn-success'>تعديل</button>
                                            </form>
                                            <!-- زر حذف -->
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='describe_page_id' value='$describe_page_id' />
                                                <button type='submit' name='action' value='delete' class='btn btn-danger'>حذف</button>
                                            </form>
                                            <!-- زر تفعيل/تعطيل -->
                                            <form method='POST' style='display:inline;'>
                                                <input type='hidden' name='describe_page_id' value='$describe_page_id' />
                                                <button type='submit' name='action' value='" . ($describe_page_active == 1 ? 'deactivate' : 'activate') . "' class='btn " . ($describe_page_active == 1 ? 'btn-warning' : 'btn-success') . "'>" . ($describe_page_active == 1 ? 'تعطيل' : 'تنشيط') . "</button>
                                            </form>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align:center;'>لا توجد بيانات لعرضها</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--End Advanced Tables -->
    </div>
</div>

<?php
include('include/footer.php');
?>
