<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <link rel="icon" href="images/1.png" type="image/gif" />
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title>إسلام كوم</title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.css" />
  <!-- font awesome style -->
  <link href="../css/font-awesome.min.css" rel="stylesheet" />
  <!-- Custom styles for this template -->
  <link href="../css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="../css/responsive.css" rel="stylesheet" />
  <style>
        .team-members {
            text-align: center;
            font-family: Arial, sans-serif;
        }
        .team-members h1 {
            font-size: 2em;
            margin-bottom: 20px;
        }
        .member {
            display: inline-block;
            margin: 20px;
            text-align: center;
        }
        .member img {
            width: 300px;
            height: 300px;
            border-radius: 50%;
            object-fit: cover;
        }
        .member p {
            margin-top: 10px;
            font-size: 2.2em;
        }
     
    </style>
</head>

<body>


  <!-- header section strats -->
  <header class="header_section">
    <div class="container-fluid">
      <nav class="navbar navbar-expand-lg custom_nav-container">
        <a class="navbar-brand" href="index.html">
          <span>
            إسلام كوم
          </span>
        </a>
        <div class="" id="">

             </div>
      </nav>
    </div>
  </header>
  <!-- end header section -->

  <!-- slider section -->
 <section class="slider_section position-relative">
    <div class="slider_bg_box">
      <img src="../images/slider-bg.jpg" alt="">
    </div>
    <div class="slider_bg"></div>
    <div class="container">
      <div class="col-md-9 col-lg-8">
        <div class="detail-box">
          <h1>
          <?php
          require('../DB/dbconnect.php');
          $sql = "SELECT describe_page_name FROM describe_page WHERE describe_page_id = 6";
          $q = $con->prepare($sql);
          $q->execute();
          $row = $q->fetch();
          if ($row) {
            echo $row['describe_page_name'];
          } else {
            echo "لا يوجد وصف متاح";
          }
          ?>
            <br>
          </h1>
          <h4>
            <?php
          require('../DB/dbconnect.php');
          $sql = "SELECT describe_page_description FROM describe_page WHERE describe_page_id = 6";
          $q = $con->prepare($sql);
          $q->execute();
          $row = $q->fetch();
          if ($row) {
            echo $row['describe_page_description'];
          } else {
            echo "لا يوجد وصف متاح";
          }
          ?>
        </h4>
        <div>
          <a href="#top" class="slider-link">
            تعرف أكثر
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- end slider section -->

  
  <div id="top">
    <!-- about section -->
    <br>
      <br>
      <br>
  <section class="about_section  ">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="img-box">
            <img src="../images/about-img.jpg" alt="">
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <h2>
              <?php
          require('../DB/dbconnect.php');
          $sql = "SELECT describe_page_name FROM describe_page WHERE describe_page_id = 8";
          $q = $con->prepare($sql);
          $q->execute();
          $row = $q->fetch();
          if ($row) {
            echo $row['describe_page_name'];
          } else {
            echo "لا يوجد وصف متاح";
          }
          ?>
              </h2>
            </div>
            <p>
            <?php
          require('../DB/dbconnect.php');
          $sql = "SELECT describe_page_description FROM describe_page WHERE describe_page_id = 8";
          $q = $con->prepare($sql);
          $q->execute();
          $row = $q->fetch();
          if ($row) {
            echo $row['describe_page_description'];
          } else {
            echo "لا يوجد وصف متاح";
          }
          ?>
            </p>
            <a href="#down">
              Read More
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- end about section -->
  </div>
  <br>

     
      <div id="down">
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
 
		
				
      <div class="team-members">
        <h1>الأقسام</h1>
       
        <div class="member">
          <a href="../php/quran.php"> <img src="../images/5.png" alt="Full Name">
          <p>القرآن الكريم</p></a>
           
        </div>
        <div class="member">
          <a href="../php/sharawy.php"> <img src="../images/p22.png" alt="Full Name">
          <p>الشعراوي</p></a>
           
        </div>
        <div class="member">
          <a href="../php/monoa3t.php"> <img src="../images/p3.png" alt="Full Name">
          <p>منوعات</p></a>
           
        </div>
       
    </div>

  <?php
require ('footer.php')
?>


  <!-- jQery -->
  <script src="js/jquery-3.4.1.min.js"></script>
  <!-- bootstrap js -->
  <script src="js/bootstrap.js"></script>
  <!-- custom js -->
  <script src="js/custom.js"></script>

</body>

</html>