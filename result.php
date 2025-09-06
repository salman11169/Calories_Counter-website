<!DOCTYPE html>
<html lang="en">
	
<style>
.alart{
	padding:15px;
	margin-bottom:20px;
	border:1px solid transparent;
	border-radius:4px;
}
.alart-warning{
	background-color: #ffc107;
	border-color:#ffc107;
	color:#38393d;
}

</style>
<head>
	<title>CALORIES COUNTER</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="images1/icons/fav.ico" />
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css1/util.css">
	<link rel="stylesheet" type="text/css" href="css1/main.css">
	<!--===============================================================================================-->
	  <!-- slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/assets/owl.carousel.min.css" />

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body>
	<?php
include 'header.php';
?>
 <?php
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    $age = $_POST['age'];

    // Check if height is numeric
    if (!is_numeric($height)) {
        echo "<div class='alert alert-warning'>";
        echo "<p><strong>Warning!</strong> The height you entered is invalid.</p>";
        echo "</div>";
    } else if ($height < 100) {
        echo "<div class='alert alert-warning'>";
        echo "<h3><strong>تحذير!</strong> الطول الذي أدخلته غير صحيح</h3>";
        echo "</div>";
		echo"<div class='container-contact100-form-btn'>";
				echo"<a href='index1.php'><button type='submit' class='btn btn-info' value='Kirim'>  رجوع</button></a>";
					echo"</div>";
      echo "</div>";
    } else {
        // Calculate BMI and category
        $convertM2 = $height / 100;
        $pangkat2 = $convertM2 * $convertM2;
        $resultCategory = $weight / $pangkat2;

        if ($gender == "men") {
            if ($resultCategory < 18.5) {
                $category = "نقص وزن";
            } else if ($resultCategory >= 18.5 && $resultCategory <= 22.9) {
                $category = "وزن طبيعي";
            } else if ($resultCategory >= 23 && $resultCategory <= 29.9) {
                $category = "وزن زائد";
            } else if ($resultCategory >= 30) {
                $category = "بدانة";
            }
            $caloriesNeed = 66.47+(13.75 * $weight)+(5.003 * $height)-(6.676 * $age);
        } else if ($gender == "women") {
            if ($resultCategory < 18.5) {
                $category = "نقص وزن";
            } else if ($resultCategory >= 18.5 && $resultCategory <= 22.9) {
                $category = "وزن طبيعي";
            } else if ($resultCategory >= 23 && $resultCategory <= 29.9) {
                $category = "وزن زائد";
            } else if ($resultCategory >= 30) {
                $category = "بدانة";
            }
            $caloriesNeed = 655.1+(9.563* $weight)+(1.850* $height)-(4.676* $age);
        }

      
    
?>

	<div class="bg-contact100" style="background-image: url('images1/bg-01.jpg');">
		<div class="container-contact100">
			<div class="wrap-contact100">
				<div class="contact100-pic js-tilt" data-tilt>
					<img src="images1/img-02.png" alt="IMG">
				</div>

				<form class="contact100-form">
					<span class="contact100-form-title" style="    text-align: right;">
						النتيجة
					</span>

                    <h5 style="font-size: 1.25rem;
					margin-right: -30px;
					 text-align: end;">الأسم: <?php echo $name ?><br>العمر: <?php echo $age?> سنة<br>الطول: <?php echo $height ?> سم<br>الوزن: <?php echo $weight?>كجم
                    <br>حالة الجسم <?php echo $category ?><br>السعرات الحرارية اللازمة: <?php echo $caloriesNeed?> سعرة حرارية
					<br>
					<br>
                    </h5>
				
	              
		             <br>
                    <center><h1><a href="index1.php"><h1>إحسب من جديد</h1></a></h1></center>
				</form>
			</div>
		</div>
	</div>

	<?php
include 'footer.php';
?>
	<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/tilt/tilt.jquery.min.js"></script>
	<script>
		$('.js-tilt').tilt({
			scale: 1.1
		})
	</script>
	<!--===============================================================================================-->
	<script src="js1/main.js"></script>

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag() { dataLayer.push(arguments); }
		gtag('js', new Date());

		gtag('config', 'UA-23581568-13');
	</script>
<?php
	}
?>
</body>

</html>