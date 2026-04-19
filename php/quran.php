<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Restoran - Bootstrap Restaurant Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Pacifico&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.css" />
    <link href="../css/font-awesome.min.css" rel="stylesheet" />
    <link href="../css/responsive.css" rel="stylesheet" />
    <link href="../css/style.css" rel="stylesheet">
    <link href="../css/style2.css" rel="stylesheet">
</head>

<body>
   
    <!-- Team Start -->
    <div class="container-xxl pt-5 pb-3">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h5 class="section-title ff-secondary text-center text-primary fw-normal">Team Members</h5>
                <h1 class="mb-5">القرّاء</h1>
            </div>
             
            <?php
            require('../DB/dbconnect.php');

            // جلب البيانات من قاعدة البيانات
            $sql = "SELECT * FROM describe_categories where categories_id=41  ";
            $q = $con->prepare($sql);
            $q->execute();
            ?>

            <!-- دوارة الفئات -->
            <div class="row">
                <?php
                if ($q->rowCount()) {
                    foreach ($q->fetchAll() as $row) {
                        $describe_categories_name = $row["describe_categories_name"];
                        $describe_categories_img = $row["describe_categories_img"];
                        $describe_categories_file = $row["describe_categories_file"];
                        $describe_categories_id = $row["describe_categories_id"];
                        
                        // تعديل المسار للصور والملفات
                        $imagePath = '../images/' . $describe_categories_img; // المسار الصحيح للصور
                        $filePath = '../images/' . $describe_categories_file; // المسار الصحيح للملفات
                        
                        echo "
                        <div class='col-lg-3 col-md-6 mb-4'>
                            <div class='team-item text-center rounded overflow-hidden'>
                                <div class='rounded-circle overflow-hidden m-4'>
                                    <img class='img-fluid' src='$imagePath' alt='$describe_categories_name'>
                                </div>
                                <h5 class='mb-0'>$describe_categories_name</h5>
                                <div class='d-flex justify-content-center mt-3'>
                                    <a href='$filePath' download>
                                        <i class='fa fa-download' aria-hidden='true'></i>
                                    </a>
                                </div>
                            </div>
                        </div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
    <!-- Team End -->
    
    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    
    <?php
    require ('footer.php')
    ?>
</body>

</html>
